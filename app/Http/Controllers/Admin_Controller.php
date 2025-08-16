<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Admin_Controller extends Controller
{
    public function index()
    {
        return view('admin.admin_user');
    }


    public function add_user(Request $request)
    {
        $request->validate([
            'FirstName'      => 'required|min:2|max:30|alpha',
            'LastName'       => 'required|min:2|max:30|alpha',
            'gender'         => 'required',
            'email'          => 'required|email',
            'mobile'         => 'required|digits:10',
            'role'           => 'required|in:Admin,User,Manager',
            'status'         => 'required|in:Active,Inactive',
            'profile_image'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simulated Save Logic (No DB)
        $data = $request->all();

        // You can store the image in public folder (optional)
        if ($request->hasFile('profile_image')) {
            $filename = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('uploads'), $filename);
            $data['profile_image'] = $filename;
        }

        // Just return back for now
        return back()->with('success', 'User added successfully!');
    }

    public function update_user(Request $request)
    {
        $request->validate([
            'FirstName'      => 'required|min:2|max:30|alpha',
            'LastName'       => 'required|min:2|max:30|alpha',
            'gender'         => 'required',
            'email'          => 'required|email',
            'mobile'         => 'required|digits:10',
            'role'           => 'required|in:Admin,User,Manager',
            'status'         => 'required|in:Active,Inactive',
            'profile_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simulated Update Logic (No DB)
        $data = $request->all();

        if ($request->hasFile('profile_image')) {
            $filename = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('uploads'), $filename);
            $data['profile_image'] = $filename;
        }

        return back()->with('success', 'User updated successfully!');
    }



    public function add_product(Request $request)
    {
        $request->validate([
            'productName' =>  'required|alpha|min:3|max:50',
            'productPrice' => 'required|numeric|min:1',
            'productDescription' => 'required|string|min:3|max:100',
            'productCategory' => 'required|in:City Bikes,Mountain Bikes (MTB),Electric Bikes (e-Bikes),Accessories',
            'productFile' => 'required|imags|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'productName.required' => 'Product name is required.',
            'productName.min' => 'Product name must be at least 3 characters.',
            'productPrice.required' => 'Price is required.',
            'productPrice.numeric' => 'Price must be a valid number.',
            'productDescription.required' => 'Description is required.',
            'productCategory.in' => 'Please select a valid category.',
            'productFile.required' => 'Product image is required.',
            'productFile.image' => 'File must be an image (jpeg,png,jpg,webp) .',
            'productFile.mimes' => 'Only jpeg, png, jpg, and webp formats are allowed.',
        ]);

        // Handle file upload
        $imageName = null;
        if ($request->hasFile('productFile')) {
            $image = $request->file('productFile');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $imageName);
        }

        return back()->with('success', 'Product added successfully!');
    }

    public function add_categories(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'description' => 'required|string|min:2|max:255',
        ]);

        // Save logic here...

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function update_categories(Request $request)
    {
        $request->validate([
            'edit_name' => 'required|alpha|max:100',
            'edit_description' => 'required|string|max:255',
        ]);

        // Update logic here...

        return redirect()->back()->with('success', 'Category updated successfully!');
    }



    public function order_index()
    {
        return view('admin.admin_Order');
    }

    public function add_order(Request $request)
    {
        $request->validate([
            'productName' => 'required|alpha|min:1|max:80',
            'email' => 'required|email|max:80',
            'quantity' => 'required|integer|min:1|max:80',
            'amount' => 'required|numeric|min:0',
            'coupon' => 'nullable|string|max:50',
            'discount' => 'nullable|numeric|min:0',
            'paymentStatus' => 'required|in:Paid,Unpaid,Failed',
            'address' => 'required|string|max:500',
            'city' => 'required|alpha|min:1|max:100',
            'postalCode' => 'required|string|min:6|max:20',
            'deliveryStatus' => 'required|in:Pending,Shipped,Delivered,Cancelled',
        ]);

        return redirect()->back()->with('success', 'Order added successfully!');
    }

    public function update_order(Request $request)
    {
        $request->validate([
            'productName' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'quantity' => 'required|integer|min:1',
            'amount' => 'required|numeric|min:0',
            'coupon' => 'nullable|string|max:50',
            'discount' => 'nullable|numeric|min:0',
            'paymentStatus' => 'required|in:Paid,Unpaid,Failed',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postalCode' => 'required|string|max:20',
            'deliveryStatus' => 'required|in:Pending,Shipped,Delivered,Cancelled',
        ]);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }



    // public function edit($id)
    // {
    //     $product = Product::findOrFail($id);
    //     return view('admin.City_bikes', compact('product'));
    // }

    // public function destroy($id)
    // {
    //     Product::findOrFail($id)->delete();
    //     return redirect()->back()->with('success', 'Product deleted successfully.');
    // }

    // }    

    public function update_products(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'productName' => 'required|string|max:100',
            'productPrice' => 'required|numeric',
            'productDescription' => 'nullable|string',
            'productCategory' => 'required|string',
            'productFile' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // File upload logic
        if ($request->hasFile('productFile')) {
            $file = $request->file('productFile');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('all_images'), $filename);
            // Optional: store $filename somewhere (e.g., in a log file or JSON)
        }

        // Return back with success message
        return back()->with('success', 'Product updated successfully!');
    }

    public function profile_index()
    {
        return view('admin/admin_profile'); // Or your correct path
    }

    public function update_profiles(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|min:2|max:50',
            'email'         => 'required|email',
            'phone'         => 'required|digits:10',
            'bio'           => 'required|string|min:2|max:255',
            'profileImage'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('profileImage')) {
            $imagePath = $request->file('profileImage')->store('profile_images', 'public');
            // Store $imagePath in DB if needed
        }

        // Save $validated to DB if using model

        return back()->with('success', 'Profile updated successfully!');
    }
    public function add_offer(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|min:1|max:100',
            'description'   => 'required|string|min:1|max:255',
            'product_count' => 'required|integer|min:1|max:100',
            'start_date'    => 'required|date|after_or_equal:today',
            'end_date'      => 'required|date|after:start_date',
        ]);

        // Offer::create($validated);

        return back()->with('success', 'Offer added successfully!');
    }


    public function update_offer(Request $request)
    {
        $validated = $request->validate([
            'id'            => 'required',
            'title'         => 'required|string|min:3|max:100',
            'description'   => 'required|string|min:5',
            'product_count' => 'required|integer|min:1',
            'start_date'    => 'required|date',
            'end_date'      => 'required|date|after_or_equal:start_date',
        ]);

        // Offer::find($request->id)->update($validated);

        return redirect()->back()->with('success', 'Offer updated successfully!');
    }
}
