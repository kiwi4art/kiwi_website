<?php
namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Mail\ContactReceipt;
use App\Models\Contact;
use App\Models\PortfolioCategory;
use App\Models\PortfolioPack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function token()
    {
        return response()->json(['token'=>csrf_token()])->header('Cache-Control','private, no-store');
    }

    public function store(Request $request)
    {
        $isQuote = config('kiwi.launch_frontend') || $request->hasAny(['service','quantity','phone']);
        $common = ['name'=>['required','string','max:100'],'email'=>['required','email:rfc','max:254']];
        if ($isQuote) {
            $slug = ['packaging'=>'labels','websites'=>'web','website'=>'web'];
            $request->merge(['service'=>$slug[$request->string('service')->toString()] ?? $request->input('service')]);
            $request->merge(['phone'=>preg_replace('/[\s().-]+/u','',$request->string('phone')->toString())]);
            $v = $request->validate($common + [
                'phone'=>['required','regex:/^\+?[0-9]{7,16}$/D'],'service'=>['required','string', Rule::exists('portfolio_categories','slug')->where('active',true)],
                'package'=>['nullable','string',Rule::prohibitedIf(fn () => $request->input('service') !== 'labels'),Rule::exists('portfolio_packs','slug')->where('published',true)],
                'quantity'=>['required','integer','min:1','max:9999'],'variants'=>['nullable','integer','min:1','max:9999'],
                'deadline'=>['required','date_format:Y-m-d','after_or_equal:today'],'notes'=>['nullable','string','max:800'],
            ]);
            $category = PortfolioCategory::where('slug',$v['service'])->firstOrFail();
            $pack = filled($v['package'] ?? null) ? PortfolioPack::where('slug',$v['package'])->first() : null;
            $summary = implode("\n", array_filter([
                "الخدمة: {$category->name}",$pack ? "الباقة: {$pack->name}" : null,"العدد: {$v['quantity']}",
                isset($v['variants']) ? "عدد الأصناف: {$v['variants']}" : null,"الموعد: {$v['deadline']}",$v['notes'] ?? null,
            ]));
            $data = ['name'=>$v['name'],'email'=>$v['email'],'phone_number'=>$v['phone'],'subject'=>'طلب عرض سعر: '.$category->name,'message'=>$summary,
                'quote_request'=>collect($v)->only(['service','package','quantity','variants','deadline','notes'])->all()];
        } else {
            $data = $request->validate($common + [
                'phone_number'=>['required','string','max:32'],'subject'=>['required','string','max:150'],'message'=>['required','string','max:2000'],
            ]);
        }

        $admin = config('kiwi.admin_mail');
        abort_unless(is_string($admin) && filter_var($admin,FILTER_VALIDATE_EMAIL),503,'خدمة استقبال الطلبات غير مهيأة.');
        $contact = DB::transaction(function () use ($data,$admin) {
            $contact = Contact::create($data);
            Mail::to($admin)->queue(new ContactMail($contact->name,$contact->email,$contact->phone_number,$contact->subject,$contact->message));
            Mail::to($contact->email)->queue(new ContactReceipt($contact->name,$contact->id));
            return $contact;
        });

        if ($request->expectsJson()) return response()->json(['message'=>'استلمنا طلبك.','reference'=>$contact->id],201);
        return redirect()->to('/#contact')->with('success','استلمنا طلبك.');
    }
}
