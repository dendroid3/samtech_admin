<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\Property;
use App\Models\PropertyImage;

class PropertiesController extends Controller
{
    public function create(Request $request)
    {
        // Store primary Image
        $primary_image = $request -> file('primaryImage');
        $primary_image_extension = $primary_image->getClientOriginalExtension();
        $primary_image_file_name = time() . '_' . Str::random(10) . '.' . $primary_image_extension;

        // Store the image in the public folder
        $primary_image->move(public_path('property_images'), $primary_image_file_name);

        // Generate the URL for the stored image
        $primary_image_url = "/property_images/" . $primary_image_file_name;

        $property = new Property();
        $property->title = $request-> title;
        $property->description = $request->description;
        $property->location = $request->location;
        $property->property_type = $request->property_type;
        $property->price = $request->price;
        $property->bedrooms = $request->bedrooms;
        $property->bathrooms = $request->bathrooms;
        $property->is_active = true;
        $property->image_url = $primary_image_url;
        $property->save();

        $secondary_images = $request -> file('secondaryImages');
        foreach ($secondary_images as $image) {
            $filename = time() . '_' . $image->getClientOriginalName();
            
            // Store the image in the public folder
            $image->move(public_path('property_images'), $filename);

            // Generate the URL for the stored image
            $imageUrl = "/property_images/" . $filename;

            $property->propertyImages()->create([
                'property_id' => $property -> id,
                'image_url' => $imageUrl
            ]);
        }

        return response()->json([
            'message' => 'Property created successfully'
        ]);
    }

    public function get(Request $request)
    {
        $query = Property::query() -> where('is_active', true);

        if ($request->has('property_type')) {
            $query->where('property_type', $request->input('property_type'));
        }

        if ($request->has('location')) {
            $query->where('location', $request->input('location'));
        }

        $properties = $query-> paginate(10);
        return response()->json(
            $properties
        );
    }

    public function view(Request $request)
    {
        $property = Property::find($request->property_id);

        if(!$property) {
            return response()->json([
                'message' => 'Property not found'
            ], 404);
        }
        $property->propertyImages;
        
        return response()->json(
            $property
        );
    }

    public function update(Request $request){
        $property = Property::find($request->property_id);

        if($request -> file('primaryImage')){
            $primary_image = $request -> file('primaryImage');
            $primary_image_extension = $primary_image->getClientOriginalExtension();
            $primary_image_file_name = time() . '_' . Str::random(10) . '.' . $primary_image_extension;
    
            // Store the image in the public folder
            $primary_image->move(public_path('property_images'), $primary_image_file_name);
    
            // Generate the URL for the stored image
            $primary_image_url = "/property_images/" . $primary_image_file_name;
        } else {
            $primary_image_url = $property -> image_url;
        }

        $property->title = $request->title;
        $property->description = $request->description;
        $property->property_type = $request->property_type;
        $property->location = $request->location;
        $property->price = $request->price;
        $property->bedrooms = $request->bedrooms;
        $property->bathrooms = $request->bathrooms;
        $property->image_url = $primary_image_url;

        if($request->removedSecondaryImages){
            $removedSecondaryImages = explode(',', $request->removedSecondaryImages);
            foreach ($removedSecondaryImages as $image_url) {
                $property_image = PropertyImage::query()->where('property_id', $request->property_id)->where('image_url', $image_url)->first();
                if ($property_image) {
                    $property_image->delete();
                }
            }
        }

        if($request->secondaryImages){
            $secondary_images = $request -> file('secondaryImages');
            foreach ($secondary_images as $image) {
                $filename = time() . '_' . $image->getClientOriginalName();
                
                // Store the image in the public folder
                $image->move(public_path('property_images'), $filename);
    
                // Generate the URL for the stored image
                $imageUrl = "/property_images/" . $filename;
    
                $property->propertyImages()->create([
                    'property_id' => $property -> id,
                    'image_url' => $imageUrl
                ]);
            }
        }

        $property->push();
        
        return response()->json([
            'message' => 'Property updated successfully'
        ]);
    }

    public function types_and_locations(Request $request)
    {
        $locationsWithTypes = Property::where('is_active', true)
            -> select('location')
            ->distinct()
            ->get()
            ->map(function ($location) {
                $location->property_types = Property::select('property_type')
                    ->where('location', $location->location)
                    ->distinct()
                    ->get();
                return $location;
            });

        return response()->json(
            $locationsWithTypes
        );
    }

    public function delete(Request $request)
    {
        $property = Property::find($request->property_id);

        if(!$property) {
            return response()->json([
                'message' => 'Property not found'
            ], 404);
        }

        $property->is_active = false;
        $property->save();

        return response()->json([
            'message' => 'Property deleted successfully'
        ]);
    }
}
