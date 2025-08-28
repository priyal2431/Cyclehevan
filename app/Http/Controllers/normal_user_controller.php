<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Register;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\VerifyEmail;

class normal_user_controller extends Controller
{

    public function sign_up(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:registers,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'gender' => 'required|in:male,female,other',
            'profile' => 'nullable|image|max:2048',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Handle profile photo upload
        $profilePath = null;
        if ($request->hasFile('profile')) {
            $profilePath = $request->file('profile')->store('profiles', 'public');
        }

        $user = new Register();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->phone;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->pincode = $request->pincode;
        $user->gender = $request->gender;
        $user->profile_photos = $profilePath;
        $user->password = Hash::make($request->password);
        $user->verification_token = Str::random(64);
        $user->is_verified = false;
        $user->user_type = 'user';
        $user->save();

        // Send verification email
        Mail::to($user->email)->send(new VerifyEmail($user));

        return redirect('/login')->with('success', 'Account created successfully! Please verify your email.');
    }



    public function verifyEmail($token)
    {
        $user = Register::where('verification_token', $token)->first();

        if (!$user) {
            return redirect('/login')->with('error', 'Invalid verification token.');
        }

        $user->is_verified = true;
        $user->verification_token = null; // Clear token after verification
        $user->verified_at = now();
        $user->save();

        return redirect('/login')->with('success', 'Email verified successfully! You can now login.');
    }

    public function showForgotForm()
    {
        return view('forgot_password');
    }

    // Step 2: Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:registers,email',
        ]);

        $otp = rand(100000, 999999);


        // Save OTP in session
        Session::put('otp', $otp);
        Session::put('reset_email', $request->email);

        // Send Email
        Mail::send('emails.otp_send', ['otp' => $otp], function ($message) use ($request) {
    $message->to($request->email)
            ->subject('Password Reset OTP');
});


        return redirect()->route('forgot.password.otp')->with('success', 'OTP sent to your email.');
    }

    // Step 3: Show OTP Form
    public function showOtpForm()
    {
        return view('verify-otp');
    }

    // Step 4: Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        if ($request->otp == Session::get('otp')) {
            return redirect()->route('forgot.password.reset')->with('success', 'OTP verified! Enter new password.');
        }

        return back()->withErrors(['otp' => 'Invalid OTP']);
    }

    // Step 5: Show Reset Form
    public function showResetForm()
    {
        return view('reset-password');
    }

    // Step 6: Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Register::where('email', Session::get('reset_email'))->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Clear session
        Session::forget(['otp', 'reset_email']);

        return redirect('/login')->with('success', 'Password reset successfully!');
    }


    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // ✅ Set email in session
            session(['user_email' => $user->email]);

            if ($user->user_type === 'admin') {
                return redirect()->route('admin/dashboard');
            } elseif ($user->user_type === 'user') {
                return redirect()->route('home1');
            } else {
                Auth::logout();
                return redirect()->route('login')->withErrors([
                    'email' => 'Unauthorized role.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }



    public function review_form(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|string|min:2',
            'rating' => 'required|min:1',
            'message' => 'required',
        ]);

        return redirect('/view_product');
    }

    public function edt_profile(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'pin' => 'required|digits:6',
            'gender' => 'required|in:Male,Female,Other',
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

        ], [
            'password.regex' => 'Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special character (!@#$%^&*~`).',
        ]);

        return redirect('/profile');
    }

    public function edt_password(Request $request)
    {
        $valid = $request->validate([
            'password' => 'required | regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*[\d])(?=.*[]!@#$%^&*~`]).+$/|min:8',
        ]);
        return redirect('/profile');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*[\d])(?=.*[]!@#$%^&*~`]).+$/|min:8',
            'new_password' => 'required|regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*[\d])(?=.*[]!@#$%^&*~`]).+$/|min:8|different:current_password',
            'confirm_password' => 'required|regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*[\d])(?=.*[]!@#$%^&*~`]).+$/|same:new_password',
        ]);

        return redirect('/profile');
    }

    public function validate_mail_forgot_pass(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        return redirect('/forgot-password');
    }

    public function Contect_us_store(Request $request)
    {
        // Validate the form input
        $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        $contact = new Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();


        return redirect()->route('home')->with('success', 'Thanks! Your message has been sent.');
    }


    public function index()
    {
        $banner = Banner::first();
        $categories = Category::all();
        $products = Product::take(4)->get();

        return view('welcome', compact('banner', 'categories', 'products'));
    }

    public function index_login()
    {
        $banner = Banner::first();
        $categories = Category::all();
        $products = Product::take(4)->get();

        return view('after-login-index', compact('banner', 'categories', 'products'));
    }

    public function showCategory($id)
    {
        $category = Category::where('id', $id)
            ->with('products')
            ->firstOrFail();

        $categories = Category::all();
        $products = $category->products;
        $banner = Banner::first();

        return view('products', compact('category', 'categories', 'products', 'banner'));
    }

    public function showCategoryAfterLogin($id)
    {
        $category = Category::where('id', $id)
            ->with('products')
            ->firstOrFail();

        $categories = Category::all();
        $products = $category->products;
        $banner = Banner::first();

        return view('after-login-product', compact('category', 'categories', 'products', 'banner'));
    }
    public function add_to_wishlist($id)
    {
        $product = Product::find($id);
        $wishlist = session()->get('wishlist', []);

        if (!isset($wishlist[$id])) {
            $wishlist[$id] = [
                'name'  => $product->name,
                'price' => $product->price,
                'image' => $product->image,
            ];
        }

        session()->put('wishlist', $wishlist);
        return back()->with('success', 'Product added to wishlist!');
    }

    public function view_wishlist()
    {
        $wishlist = session()->get('wishlist', []);
        return view('wishlist', compact('wishlist'));
    }

    public function remove_from_wishlist($id)
    {
        $wishlist = session()->get('wishlist', []);
        if (isset($wishlist[$id])) {
            unset($wishlist[$id]);
            session()->put('wishlist', $wishlist);
        }
        return back()->with('success', 'Product removed from wishlist!');
    }

    // ---------- CART --------
    // Show cart
    public function indexs()
    {
        $user_email = Auth::user()->email; // get logged-in user's email
        $cart_items = Cart::where('user_email', $user_email)->get();
        $grand_total = $cart_items->sum(fn($item) => $item->total_price);

        return view('add-to-cart', compact('cart_items', 'grand_total', 'user_email'));
    }


    public function add(Request $request)
    {
        $request->validate([
            'user_email' => 'required|email',
            'product_name' => 'required',
            'product_img' => 'required',
            'product_price' => 'required|numeric',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = new Cart();
        $cart->user_email    = $request->user_email;
        $cart->product_name  = $request->product_name;
        $cart->product_img   = $request->product_img;
        $cart->product_price = $request->product_price;
        $cart->quantity      = $request->quantity;
        $cart->save();


        return redirect()->back()->with('success', 'Item added to cart!');
    }

    public function remove($id)
    {
        Cart::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Item removed!');
    }
    public function increase($id)
    {
        $cart = Cart::findOrFail($id);

        // Get the related product
        $product = Product::where('name', $cart->product_name)->first();

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found!');
        }

        // Check stock
        if ($cart->quantity < $product->stock) {
            $cart->quantity += 1;
            $cart->save();
            return redirect()->back()->with('success', 'Quantity increased!');
        } else {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }
    }


    public function decrease($id)
    {
        $cart = Cart::findOrFail($id);

        if ($cart->quantity > 1) {
            $cart->quantity -= 1;
            $cart->save();
        } else {
            // Optional: remove item if quantity reaches 0
            $cart->delete();
        }

        return redirect()->back()->with('success', 'Quantity updated!');
    }
}
