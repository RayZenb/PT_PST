<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $activeType = (string) $request->query('tipe', 'all');
        if (! in_array($activeType, ['all', 'photo', 'video'], true)) {
            $activeType = 'all';
        }

        $galleries = Gallery::query()
            ->orderBy('id')
            ->get();

        return view('public.gallery', compact('galleries', 'activeType'));
    }
}
