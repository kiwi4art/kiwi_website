<?php

namespace App\Http\Controllers;

use App\Enums\TypeEnum;
use App\Models\Content;
use App\Services\ContentService;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    protected $contentService;
    public function __construct(ContentService $contentService)
    {
        $this->contentService = $contentService;
    }

    public function indexServices()
    {
        $services = $this->contentService->getContents(TypeEnum::SERVICE);

        return view('admin.service.index', compact('services'));
    }
    public function indexAbout()
    {
        $about =  $this->contentService->getContents(TypeEnum::ABOUT);
        return view('admin.about.index', compact('about'));
    }
    public function indexQuestions()
    {
        $questions = $this->contentService->getContents(TypeEnum::QUESTION);
        return view('admin.question.index', compact('questions'));
    }
    public function indexTeam()
    {
        $team = $this->contentService->getContents(TypeEnum::TEAM);
        return view('admin.team.index', compact('team'));
    }
    public function indexClient()
    {
        $clients = $this->contentService->getContents(TypeEnum::CLIENT);
        return view('admin.client.index', compact('clients'));
    }
    public function create(Request $request)
    {
        // dd($type);
        if (TypeEnum::SERVICE->value == $request->type) {
            return view('admin.service.cu');
        } else if (TypeEnum::ABOUT->value == $request->type) {
            return view('admin.about.cu');
        } else if ($request->type == TypeEnum::QUESTION->value) {
            return view('admin.question.cu');
        } else if ($request->type == TypeEnum::TEAM->value) {
            return view('admin.team.cu');
        } else if ($request->type == TypeEnum::CLIENT->value) {
            return view('admin.client.cu');
        }
    }

    public function store(Request $request)
    {
        // return $request;
        $content = $this->contentService->createContent($request);
        return redirect()->route('contents.' . TypeEnum::tryFrom($content->type)->label())->with('success', 'Created successfully!');
    }

    public function show(Content $content)
    {
        //
    }
    public function edit($contentId)
    {
        $content = $this->contentService->getContent($contentId);

        if ($content->type == TypeEnum::SERVICE->value) {
            return view('admin.service.cu', compact('content'));
        } else if ($content->type == TypeEnum::ABOUT->value) {
            return view('admin.about.cu', compact('content'));
        } else if ($content->type == TypeEnum::QUESTION->value) {
            return view('admin.question.cu', compact('content'));
        } else if ($content->type == TypeEnum::TEAM->value) {
            return view('admin.team.cu', compact('content'));
        } else if ($content->type == TypeEnum::CLIENT->value) {
            return view('admin.client.cu', compact('content'));
        }
    }
    public function update(Request $request, $contentId)
    {
        $content = $this->contentService->getContent($contentId);
        $this->contentService->updateContent($content, $request);
        return redirect()->route('contents.' . TypeEnum::tryFrom($content->type)->label())->with('success', 'Updated successfully!');
    }
    public function destroy($contentId)
    {
        $content = $this->contentService->getContent($contentId);
        $this->contentService->deleteContent($content);
        return redirect()->route('contents.' . TypeEnum::tryFrom($content->type)->label())->with('success', 'Deleted successfully!');
    }
}
