<?php

namespace App\Services;

use App\Models\Content;

class ContentService
{
    public function createContent($request)
    {
        return Content::create([
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'image_path' => !is_null($request->file('image_path')) ? uploadFileInPublic($request->file('image_path'), 'Image/Services') : null,
            'index' => $request->index,
            'type' => $request->type,
        ]);
    }
    public function getContents($type = null)
    {
        return is_null($type) ?
            Content::paginate(10) :
            Content::where('type',  $type)->orderBy('index')->paginate(10);
    }
    public function getContent($contentId)
    {
        return Content::findOrFail($contentId);
    }
    public function deleteContent($content)
    {
        return $content->delete();
    }
    public function updateContent($contect, $request)
    {
        return $contect->update([
            'title' => $request->title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'image_path' => !is_null($request->file('image_path')) ? uploadFileInPublic($request->file('image_path'), 'Image/Services') : null,
            'index' => $request->index,
            'type' => $request->type,
        ]);
    }
}
