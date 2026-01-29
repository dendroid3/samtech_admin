<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Land;
use App\Models\LandImage;
use Illuminate\Support\Str;


class LandController extends Controller
{
    public function create(Request $request)
    {
        // Store primary Image
        $primary_image = $request -> file('primaryImage');
        $primary_image_extension = $primary_image->getClientOriginalExtension();
        $primary_image_file_name = time() . '_' . Str::random(10) . '.' . $primary_image_extension;

        // Store the image in the public folder
        $primary_image->move(public_path('land_images'), $primary_image_file_name);

        // Generate the URL for the stored image
        $primary_image_url = "/land_images/" . $primary_image_file_name;


        $land = new Land();
        $land->title = $request-> title;
        $land->description = $request->description;
        $land->location = $request->location;
        $land->price = $request->price;

        if($request -> status == 'available'){
            $land->is_active = true;
        } else {
            $land->is_active = false;
        }
        $land->image_url = $primary_image_url;
        $land->save();

        $secondary_images = $request -> file('secondaryImages');
        foreach ($secondary_images as $image) {
            $filename = time() . '_' . $image->getClientOriginalName();

            // Store the image in the public folder
            $image->move(public_path('land_images'), $filename);

            // Generate the URL for the stored image
            $imageUrl = "/land_images/" . $filename;

              
            $land->landImages()->create([
                'land_id' => $land -> id,
                'image_url' => $imageUrl
            ]);
        }

        return response()->json([
            'message' => 'Land created successfully'
        ]);
    }


    public function view(Request $request)
    {
        $land = Land::find($request->land_id);

        if(!$land) {
            return response()->json([
                'message' => 'Land not found'
            ], 404);
        }

        $land->landImages;
        
        return response()->json(
            $land
        );
    }

    
    public function update(Request $request)
    {
        $land = Land::find($request->land_id);

        if(!$land) {
            return response()->json([
                'message' => 'Land not found'
            ], 404);
        }

        $land -> push();

        return response()->json([
            'message' => 'Land Status Changed'
        ]);
    }

    public function edit(Request $request)
    {
        $land = Land::find($request->land_id);
 
        if(!$land) {
            return response()->json([
                'message' => 'Land not found'
            ], 404);
        }

        if($request -> file('primaryImage')){
            $primary_image = $request -> file('primaryImage');
            $primary_image_extension = $primary_image->getClientOriginalExtension();
            $primary_image_file_name = time() . '_' . Str::random(10) . '.' . $primary_image_extension;
    
            // Store the image in the public folder
            $primary_image->move(public_path('land_images'), $primary_image_file_name);
    
            // Generate the URL for the stored image
            $primary_image_url = "/land_images/" . $primary_image_file_name;
        } else {
            $primary_image_url = $land -> image_url;
        }
        
        $land->title = $request-> title;
        $land->description = $request->description;
        $land->location = $request->location;
        $land->price = $request->price;

        if($request -> status == 'available'){
            $land->is_active = true;
        } else {
            $land->is_active = false;
        }
        $land->image_url = $primary_image_url;

        if($request->removedSecondaryImages){
            $removedSecondaryImages = explode(',', $request->removedSecondaryImages);
            foreach ($removedSecondaryImages as $image_url) {
                $land_image = LandImage::query()->where('land_id', $request->land_id)->where('image_url', $image_url)->first();
                if ($land_image) {
                    $land_image->delete();
                }
            }
        }

        if($request->secondaryImages){
            $secondary_images = $request -> file('secondaryImages');
            foreach ($secondary_images as $image) {
                $filename = time() . '_' . $image->getClientOriginalName();

                // Store the image in the public folder
                $image->move(public_path('land_images'), $filename);

                // Generate the URL for the stored image
                $imageUrl = "/land_images/" . $filename;

                
                $land->landImages()->create([
                    'land_id' => $land -> id,
                    'image_url' => $imageUrl
                ]);
            }
        }

        $land -> push();

        return response()->json([
            'message' => 'Land Status Changed'
        ]);
    }

    public function get(Request $request)
    {

        \Log::info(config('database.connections.sqlite.database'));

        $query = Land::query();

        if($request -> sold){
            $query -> where('is_active', false);
        } else {
            $query -> where('is_active', true);
        }
        
        if ($request->has('location')) {
            $query->where('location', $request->input('location'));
        }
        $lands = $query->paginate(10)->appends($request->except('page'));

        return response()->json(
            $lands
        );
    }

    public function delete(Request $request)
    {
        $land = Land::find($request->land_id);

        if(!$land) {
            return response()->json([
                'message' => 'Land not found'
            ], 404);
        }

        $land->delete();

        return response()->json([
            'message' => 'Land deleted successfully'
        ]);
    }   
}
