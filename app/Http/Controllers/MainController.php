<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\User;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    public function hotelsView(){
        return view('hotels', [
            'hotels' => MainController::getAllHotels(),
            'categories' => MainController::getAllCategories(),
        ]);
    }
  
    public function addHotelDetailsView(){
        if(Auth::check()){
            return view('admin.hotel-details', [
                'hotels' => MainController::getAllHotels(),
                'categories' => MainController::getAllCategories(),
    
            ]);        
        }
        else{
            return redirect(route('login-view'))->with('message', 'You must login to access this page');
        }
        
    }
    public function addHotel(Request $request){
        $request->validate([
            'hotel_name' => 'required',
            'no_of_rooms' => 'required',
            'state_located' => 'required',
            'address' => 'required',
            'contact_1' => 'required'
        ]);
        try {
            $hotel = Hotel::create([
                'hotel_name' => strtolower($request->hotel_name),
                'no_of_rooms' => $request->no_of_rooms,
                'state_located' => strtolower($request->state_located),
                'address' => strtolower($request->address),
                'no_of_room_categories' => $request->no_of_room_categories,
                'contact_1' => $request->contact_1,
                'contact_2' => $request->contact_2

            ]);
            return MainController::addHotelDetailsView();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    public function getAllHotels(){
        return Hotel::all();
    }
    public function addRoomCategory(Request $request){
        $request->validate([
            'hotel_id' => 'required',
            'category_name' => 'required',
            'price' => 'required'
        ]);
       
            $categoryExist = DB::table('room_categories')->where('name', $request->category_name)
            ->where('hotel_id', $request->category_name)->exists();
            if ($categoryExist) {
                
                return "Category Already Exist";
            } else {
                try {
                    $room_category = DB::table('room_categories')->insert([
                        'hotel_id' => $request->hotel_id,
                        'name' => strtolower($request->category_name),
                        'price' => $request->price
                    ]);
                    return MainController::addHotelDetailsView();

                } catch (\Throwable $th) {
                    throw $th;
                }

            }

        
    }
    public function getHotelCategories($hotel_id){
        return DB::table('room_categories')->select('hotel_id', $hotel_id)->get();
    }
    public function getAllCategories(){
        return DB::table('room_categories')->orderBy('price', 'asc')->get();
    }
    public static function getCategory($category_id){
        return DB::table('room_categories')->find($category_id);
    }
    public function addRoom(Request $request){
        $request->validate([
            'hotel' => 'required',
            'room_category' => 'required',
            'room_no' => 'required'
        ]);
        try {
            $room = Room::updateOrCreate([
                'hotel_id' => $request->hotel,
                'room_no' => $request->room_no
            ],
            [
                'category_id'=> $request->room_category
            ]);
            return MainController::addHotelDetailsView();

        } catch (\Throwable $th) {
            throw $th;
        }

    }
    public function getAllRooms(){

    }
    public function getAllAvailableRooms(){

    }
    public function getAllAvailableRoomsByCategory($category_id){
        return Room::where('category_id', $category_id)->where('available', true)->get();
    }
    public function getFirstAvailableRoomByCategory($category_id){

        $room = Room::where('category_id', $category_id)->where('available', true)
        ->where('booked', false)->get();
        if(count($room)>0){
            return $room->first();
        }
        else{
            $availableRoom = Room::where('category_id', $category_id)->where('available', true)
            ->get();
            if (count($availableRoom)>0) {
                return $availableRoom->first();
            } else {
                return Room::where('category_id', $category_id)->first();
            }
            
        }
    }
    public function getBookedRooms(){
        
    }
    public static function getRoom($booking_id){
        return Room::find($booking_id);
    }
    public function bookingDetailView($booking_ref){
        $booking_id = Booking::where('booking_ref', $booking_ref)->value('id');
        return view('booking-details', [
            'booking' => Booking::find($booking_id)
        ]);
    }
    public function adminBookingDetailView($booking_ref){
        if(Auth::check()){
            $booking_id = Booking::where('booking_ref', $booking_ref)->value('id');
            return view('admin.booking-details', [
                'booking' => Booking::find($booking_id)
            ]);
        }
        else{
            return redirect(route('login-view'))->with('message', 'You must login to access this page');
        }
    }
    public function createBooking(Request $request){
        $request->validate([
            'hotel_id' => 'required',
            'check_in' => 'required',
            'check_out' => 'required',
            'phone_number' => 'required',
            'fullname' => 'required',
            'room_category' => 'required'
        ]);
            $customer = DB::table('customers')->where('phone_number', $request->phone_number)->get();
            $allotedRoom = MainController::getFirstAvailableRoomByCategory($request->room_category);
            //If There's no available room on that category send message
            if(count($customer)>0){
                $customer = $customer->first();
                try {
                    $booking = Booking::create([
                        'booking_ref' => strtolower(str()->random(12)),
                        'customer_id' => $customer->id,
                        'room_id' => $allotedRoom->id,
                        'check_in' => $request->check_in,
                        'check_out' => $request->check_out,
                    ]);
                    $allotedRoom->booked = true;
                    $allotedRoom->save();
                    // $pushController = app(PushNotificationController::class);
                    // $pushController->sendNotification();
                    return MainController::bookingDetailView($booking->booking_ref);
                    
                } catch (\Throwable $th) {
                    throw $th;
                }
            } else{
                try {
                    $customer_id = DB::table('customers')->insertGetId([
                        'name' => strtolower($request->fullname),
                        'phone_number' => $request->phone_number
                    ]);
                    $booking = Booking::create([
                        'booking_ref' => strtolower(str()->random(12)),
                        'customer_id' => $customer_id,
                        'room_id' => $allotedRoom->id,
                        'check_in' => $request->check_in,
                        'check_out' => $request->check_out
                    ]);
                    $allotedRoom->booked = true;
                    $allotedRoom->save();
                    return MainController::bookingDetailView($booking->booking_ref);

                } catch (\Throwable $th) {
                    throw $th;

                }
            } 
           
    }
    public function bookingAction(Request $request){
        
        $booking = Booking::find($request->booking_id);
        if($request->booking_action == 'confirm'){
            $booking->confirmed = true;
            $booking->save();
            $room = Room::find($booking->room_id);
            $room->available = false;
            $room->save();
            $message = "Booking Confirmed";
        }
        else{
            $booking->delete();
            $message = "Booking Deleted";
        }
        
        return redirect(route('admin-home'))->with('message' , $message);
    }
    
    public function getAllBookings(){
        return Booking::orderBy('created_at', 'desc')->get();
    }
    public function getConfirmedBookings(){
        return Booking::where('confirmed', true)->get();
    }
    public function getAllCustomers(){
        return DB::table('customers')->orderBy('created_at', 'desc')->get();
    }
    public static function getCustomer($customer_id){
        return DB::table('customers')->find($customer_id);
    }
    
    // User Authentication
    public function registerUser(Request $request){
        $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|unique:users',
            'phone_number' => 'required',
            'password' => 'required'
        ]);
            try {
                $user = User::create([
                    'firstname' => strtolower($request->firstname),
                    'lastname' => strtolower($request->lastname),
                    'email' => strtolower($request->email),
                    'phone_number' => $request->phone_number,
                    'password' => $request->password

                ]);
                return view('admin.login');
            } catch (\Throwable $th) {
                throw $th;
            }
    }
    public function loginUser(Request $request){
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        $credentials = $request->only('email', 'password');
        if(User::where('email', $request->email)->exists()){
            if(Auth::attempt($credentials)){
                return redirect(route('admin-home'));
            }
            else{
                return redirect(route('login-view'))->with('message', 'Wrong Username or Password');
            }
        }
        else{
            return redirect(route('login-view'))->with('message', 'No User Found. Please Signup');

        }
    }
    public function doLogout(){
        Session::flush();
        Auth::logout();
        return Redirect::to('/admin');
    }
    public function adminHomeView(){
        if(Auth::check()){
            return view('admin.admin-home', [
                'bookings' => MainController::getAllBookings(),
                'customers' => MainController::getAllCustomers(),
                'confirmedBookings' => MainController::getConfirmedBookings()
            ]);
        }
        else{
            return redirect(route('login-view'))->with('message', 'You must login to access this page');
        }
    }
}
