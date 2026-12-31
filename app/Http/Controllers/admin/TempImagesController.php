<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
// use Illuminate\Support\Facades\File;

class TempImagesController extends Controller
{
    public function create(Request $request)
    {

    $image = $request->image;

    if(!empty($image) && $image->isValid()) {
        $extension = $image->getClientOriginalExtension();
        $newName = time() . '_' . uniqid() . '.' . $extension;

        $tempImage = new TempImage();
        $tempImage->name = $newName;
        $tempImage->save();

        $image->move(public_path().'/temp_images', $newName);

        //FOR generate Thumbnail
        // $sourcePath = public_path().'/temp_images/'.$newName;
        // $destinationPath = public_path().'/temp_images/thumb/'.$newName;

        // $image = Image::make($sourcePath);
        // $image->fit(300, 275);
        // $image->save($destinationPath);


        return response()->json([
            'status' => true,
            'image_id' => $tempImage->id,
            'message' => 'Image uploaded successfully'
        ]);

    }


}
}
