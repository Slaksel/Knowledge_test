<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KnowledgeController extends Controller
{
    public function index(Request $request)
    {

        $themes = [
            'Тема 1' => ['Подтема 1.1', 'Подтема 1.2', 'Подтема 1.3'],
            'Тема 2' => ['Подтема 2.1', 'Подтема 2.2', 'Подтема 2.3'],
        ];

        $theme = $request->query('theme', 'Тема 1');
        if (!isset($themes[$theme])) {
            $theme = 'Тема 1'; 
        }

        $subtheme = $request->query('subtheme', $themes[$theme][0]);
        if (!in_array($subtheme, $themes[$theme])) {
            $subtheme = $themes[$theme][0]; 
        }

        $content = "Некий текст, привязанный к Подтеме $subtheme";

        return view('knowledge', [
            'themes' => $themes,
            'selectedTheme' => $theme,
            'selectedSubtheme' => $subtheme,
            'content' => $content,
        ]);
    }
}
