<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Register;
use App\Models\Category;
use App\Models\Product;
use App\models\Contact;
use App\models\Cart;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;



class Admin_Controller extends Controller
{
    // public function index()
    // {
    //     return view('admin.admin_user');
    // }


    // public function add_user(Request $request)
    // {
    //     $request->validate([
    //         'FirstName'      => 'required|min:2|max:30|alpha',
    //         'LastName'       => 'required|min:2|max:30|alpha',
    //         'gender'         => 'required',
    //         'email'          => 'required|email',
    //         'mobile'         => 'required|digits:10',
    //         'role'           => 'required|in:Admin,User,Manager',
    //         'status'         => 'required|in:Active,Inactive',
    //         'profile_image'  => 'required|image|mimes:jpeg,png,jpg|max:2048',
    //     ]);

    //     // Simulated Save Logic (No DB)
    //     $data = $request->all();

    //     // You can store the image in public folder (optional)
    //     if ($request->hasFile('profile_image')) {
    //         $filename = time() . '.' . $request->profile_image->extension();
    //         $request->profile_image->move(public_path('uploads'), $filename);
    //         $data['profile_image'] = $filename;
    //     }

    //     // Just return back for now
    //     return back()->with('success', 'User added successfully!');
    // }

    // public function update_user(Request $request)
    // {
    //     $request->validate([
    //         'FirstName'      => 'required|min:2|max:30|alpha',
    //         'LastName'       => 'required|min:2|max:30|alpha',
    //         'gender'         => 'required',
    //         'email'          => 'required|email',
    //         'mobile'         => 'required|digits:10',
    //         'role'           => 'required|in:Admin,User,Manager',
    //         'status'         => 'required|in:Active,Inactive',
    //         'profile_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    //     ]);

    //     // Simulated Update Logic (No DB)
    //     $data = $request->all();

    //     if ($request->hasFile('profile_image')) {
    //         $filename = time() . '.' . $request->profile_image->extension();
    //         $request->profile_image->move(public_path('uploads'), $filename);
    //         $data['profile_image'] = $filename;
    //     }

    //     return back()->with('success', 'User updated successfully!');
    // }

    // ------------------------------------------


    // public function index()
    // {
    //     $users = Register::all();
    //     return view('Admin_user', compact('users'));
    // }
    //     public function index()
    // {
    //     $users = Register::all();
    //     // return view('Admin.manage_users', compact('users'));
    //     return view('Admin.manage_users', compact('users'));

    // }


    // Show all users
    public function index()
    {
        $users = Register::all();
        return view('Admin.admin_user', compact('users'));
    }

    // Store new user
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|min:2|max:50',
            'email'         => 'required|email|unique:registers,email',
            'mobile'        => 'required|digits:10',
            'user_type'     => 'required|in:admin,user,manager',
            'status'        => 'required|in:Active,Inactive',
            'profile_photos' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'password'      => 'required|min:6',
        ]);

        $filename = null;
        if ($request->hasFile('profile_photos')) {
            $filename = time() . '.' . $request->profile_photos->extension();
            $request->profile_photos->move(public_path('all_images'), $filename);
        }

        $token = Str::random(64);

        $user = new Register();
        $user->name               = $request->name;
        $user->email              = $request->email;
        $user->mobile             = $request->mobile;
        $user->user_type          = $request->user_type;
        $user->is_verified        = $request->status === 'Active';
        $user->profile_photos     = $filename;
        $user->password           = Hash::make($request->password);
        $user->verification_token = $token;
        $user->save();


        return redirect()->route('users.index')->with('success', 'User added successfully!');
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = Register::findOrFail($id);

        $request->validate([
            'name'           => 'required|string|min:2|max:50',
            'email'          => 'required|email|unique:registers,email,' . $user->id,
            'mobile'         => 'required|digits:10',
            'user_type'      => 'required|in:admin,user,manager',
            'status'         => 'required|in:Active,Inactive',
            'profile_photos' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $filename = $user->profile_photos;
        if ($request->hasFile('profile_photos')) {
            $filename = time() . '.' . $request->profile_photos->extension();
            $request->profile_photos->move(public_path('all_images'), $filename);

            if ($user->profile_photos && file_exists(public_path('all_images/' . $user->profile_photos))) {
                @unlink(public_path('all_images/' . $user->profile_photos));
            }
        }

        $user->update([
            'name'           => $request->name,
            'email'          => $request->email,
            'mobile'         => $request->mobile,
            'user_type'      => $request->user_type,
            'is_verified'    => $request->status === 'Active',
            'profile_photos' => $filename,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    // Delete user
    public function destroy($id)
    {
        $user = Register::findOrFail($id);

        if ($user->profile_photos && file_exists(public_path('all_images/' . $user->profile_photos))) {
            @unlink(public_path('all_images/' . $user->profile_photos));
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }



    public function product_index(Request $request)
    {
        $query = Product::with('category')->orderBy('id', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        // 📌 Use pagination (10 per page)
        $products = $query->paginate(10)->withQueryString();

        $categories = Category::all();

        return view('Admin.Admin_Add_Products', compact('products', 'categories'));
    }


    /**
     * Add new product
     */
    public function product_add(Request $request)
    {
        $request->validate([
            'productName' => 'required|string|min:3|max:50',
            'productPrice' => 'required|numeric|min:1',
            'productDescription' => 'required|string|min:3|max:255',
            'productCategory' => 'required|exists:categories,id',
            'productstock' => 'required|numeric|min:1|max:9999',
            'productFile' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('productFile')) {
            $image = $request->file('productFile');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $imageName);
        }

        Product::create([
            'name' => $request->productName,
            'slug' => Str::slug($request->productName),
            'description' => $request->productDescription,
            'price' => $request->productPrice,
            'stock' => $request->productstock,
            'category_id' => $request->productCategory,
            'image' => $imageName,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    /**
     * Update product
     */
    public function product_update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'productName' => 'required|string|min:3|max:50',
            'productPrice' => 'required|numeric|min:1',
            'productDescription' => 'required|string|min:3|max:255',
            'productCategory' => 'required|exists:categories,id',
            'productstock' => 'required|numeric|min:1|max:9999',
            'productFile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->hasFile('productFile')) {
            if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
                unlink(public_path('uploads/products/' . $product->image));
            }
            $image = $request->file('productFile');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $imageName);
            $product->image = $imageName;
        }

        $product->update([
            'name' => $request->productName,
            'slug' => Str::slug($request->productName),
            'description' => $request->productDescription,
            'price' => $request->productPrice,
            'stock' => $request->productstock,
            'category_id' => $request->productCategory,
        ]);

        return back()->with('success', 'Product updated successfully!');
    }


    /**
     * Delete product
     */
    public function product_delete($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image && file_exists(public_path('uploads/products/' . $product->image))) {
            unlink(public_path('uploads/products/' . $product->image));
        }
        $product->delete();
        return back()->with('success', 'Product deleted successfully!');
    }

    public function Category_index()
    {
        $categories = Category::latest()->get();
        return view('Admin.Admin_Add_Categories', compact('categories'));
    }

    // Add category
    public function Category_store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|min:2|max:100',
            'description' => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $filename = null;
        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('category_images'), $filename);
        }

        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'image'       => $filename,
        ]);

        return redirect()->route('Category_index')->with('success', 'Category added successfully!');
    }

    // Update category
    public function Category_update(Request $request)
    {
        $request->validate([
            'category_id'     => 'required|exists:categories,id',
            'edit_name'       => 'required|string|min:2|max:100',
            'edit_description' => 'nullable|string|max:255',
            'edit_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $category = Category::findOrFail($request->category_id);

        $filename = $category->image;
        if ($request->hasFile('edit_image')) {
            $filename = time() . '.' . $request->edit_image->extension();
            $request->edit_image->move(public_path('category_images'), $filename);

            if ($category->image && file_exists(public_path('category_images/' . $category->image))) {
                @unlink(public_path('category_images/' . $category->image));
            }
        }

        $category->update([
            'name'        => $request->edit_name,
            'slug'        => Str::slug($request->edit_name),
            'description' => $request->edit_description,
            'image'       => $filename,
        ]);

        return redirect()->route('Category_index')->with('success', 'Category updated successfully!');
    }

    // Delete category
    public function Category_destroy(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id'
        ]);

        $category = Category::findOrFail($request->category_id);

        if ($category->image && file_exists(public_path('category_images/' . $category->image))) {
            @unlink(public_path('category_images/' . $category->image));
        }

        $category->delete();

        return redirect()->route('Category_index')->with('success', 'Category deleted successfully!');
    }

    public function contact_index()
    {
        $contacts = Contact::latest()->get();
        return view('Admin.admin_contact', compact('contacts'));
    }

    public function contact_delete($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return back()->with('success', 'Message deleted successfully!');
    }

    public function contact_reply(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Mail::send([], [], function ($mail) use ($request) {
            $mail->to($request->email)
                ->subject($request->subject)
                ->html($request->message); // Use ->html() instead of setBody
        });
        return back()->with('success', 'Reply sent successfully!');
    }

    public function cart_index()
    {
        // Group cart items by email
        $carts = Cart::all()->groupBy('user_email');

        return view('Admin.Admin_Cart', compact('carts'));
    }

    // Remove an item
    public function Cart_destroy($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();

        return redirect()->route('admin.cart')->with('success', 'Item removed from cart.');
    }
    public function cart_update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_price' => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::findOrFail($id);

        $cart->update([
            'product_name' => $request->product_name,
            'product_price' => $request->product_price,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('admin.cart')->with('success', 'Cart item updated successfully.');
    }
}
