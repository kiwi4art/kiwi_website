<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::table('contacts', fn (Blueprint $t) => $t->json('quote_request')->nullable());
        Schema::create('portfolio_categories', function (Blueprint $t) {
            $t->id(); $t->string('slug',80)->unique(); $t->string('name'); $t->unsignedInteger('position')->default(0);
            $t->boolean('active')->default(false); $t->timestamps();
        });
        Schema::create('portfolio_clients', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('logo')->nullable(); $t->string('portrait')->nullable();
            $t->string('person')->nullable(); $t->text('quote')->nullable(); $t->string('consent_reference')->nullable();
            $t->timestamp('consented_at')->nullable(); $t->boolean('published')->default(false); $t->timestamps();
        });
        Schema::create('portfolio_projects', function (Blueprint $t) {
            $t->id(); $t->string('slug',80)->unique(); $t->foreignId('category_id')->constrained('portfolio_categories')->restrictOnDelete();
            $t->foreignId('client_id')->nullable()->constrained('portfolio_clients')->nullOnDelete(); $t->string('title');
            $t->text('summary')->nullable(); $t->string('cover')->nullable(); $t->json('gallery')->nullable();
            $t->unsignedSmallInteger('year')->nullable(); $t->string('services')->nullable(); $t->text('challenge')->nullable();
            $t->text('result')->nullable(); $t->string('before')->nullable(); $t->string('after')->nullable(); $t->json('sections')->nullable();
            $t->unsignedInteger('position')->default(0); $t->boolean('featured')->default(false);
            $t->boolean('published')->default(false); $t->timestamps(); $t->index(['published','position']);
        });
        Schema::create('portfolio_packs', function (Blueprint $t) {
            $t->id(); $t->string('slug',80)->unique(); $t->string('name'); $t->string('description')->nullable();
            $t->string('duration')->nullable(); $t->text('items')->nullable(); $t->boolean('recommended')->default(false);
            $t->boolean('published')->default(false); $t->unsignedInteger('position')->default(0); $t->timestamps();
        });
        $now = now();
        // Previously approved public copy. No demo projects, quotes, prices or metrics.
        $packs = [
            ['one','لصاقة منتج واحد','لمنتج جديد أو تحديث لصاقة وحدة',"اتجاه بصري واحد للمراجعة\nتصميم لصاقة لمنتج واحد\nتهيئة الملف لمواصفات المطبعة\nصورة محاكاة للعبوة"],
            ['range','خط منتجات','خلّي كل صنف إله طابعه، وتضل المجموعة واضحة كعلامة وحدة على الرف.',"من 3 إلى 5 نكهات أو أصناف\nنظام بصري موحّد للمجموعة\nملفات للطباعة لكل صنف\nمجموعة صور محاكاة للعرض"],
            ['full','هوية مع تغليف كامل','لعلامة جديدة من الصفر',"تطوير هوية بصرية للمنتج\nنظام لصاقات وتغليف متكامل\nدليل ألوان ومقاسات\nملفات التسليم وصور العرض"],
        ];
        foreach ($packs as $i => [$slug,$name,$description,$items]) {
            DB::table('portfolio_packs')->insert(['slug'=>$slug,'name'=>$name,'description'=>$description,'items'=>$items,'published'=>true,'position'=>$i,'recommended'=>$slug==='range','created_at'=>$now,'updated_at'=>$now]);
        }
        foreach (['labels'=>'لصاقات وتغليف','web'=>'مواقع إلكترونية','apps'=>'تطبيقات موبايل','social'=>'فيديو وسوشال ميديا','identity'=>'هوية بصرية','print'=>'بوسترات وبروشورات'] as $slug => $name) {
            DB::table('portfolio_categories')->insert(['slug'=>$slug,'name'=>$name,'position'=>DB::table('portfolio_categories')->count(),'active'=>true,'created_at'=>$now,'updated_at'=>$now]);
        }
    }

    public function down(): void
    {
        foreach (['portfolio_packs','portfolio_projects','portfolio_clients','portfolio_categories'] as $table) Schema::dropIfExists($table);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
        Schema::table('contacts', fn (Blueprint $t) => $t->dropColumn('quote_request'));
    }
};
