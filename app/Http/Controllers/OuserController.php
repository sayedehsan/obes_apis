<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfilepicRequest;
use App\Http\Requests\ProfilepicUpRequest;
use App\Models\Bmi;
use App\Models\My7step;
use App\Models\Ouser;
use App\Models\Qansjson;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;
use App\Http\Requests\LoginOuserRequest;
use App\Http\Requests\StoreOuserRequest;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Requests\UpdateOuserRequest;
use Illuminate\Http\Request;
use App\Helpers\EmailHelper;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB; // for all DB queries do not need to add models individually
use Illuminate\Support\Facades\Auth;



use function Helpers\genpdf;//password check

class OuserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function emailtest($email)
    {
        $validated = [
            'logemail' => $email,
            'logmobile' => '1234567890',
            'ccode' => '+880',
            'fulname' => 'Test User',
            'password' => 'password123',
            'imgpath' => 'https://api.obesitybes.com/public/images/ousers/default.png', // default image path
            'status' => 'active', // default status
            'role' => 'user', // default role
        ];
        $pdf = Pdf::loadView('pdfs.welcome_pdf', $validated);
        $pdfContent = $pdf->output();
        EmailHelper::sendWelcomeEmailWithPdf($email, $validated, $pdfContent);
        return response()->json(['message' => 'Email Test Sent', 'status' => 200], 200);
    }

    public function index()
    {
        //$data = Ouser::all();
        //return response()->json(['message' => 'All', 'data' => $data, 'status' => 200]);
        return response()->json(['message' => 'API is working', 'status' => 200]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function login(LoginOuserRequest $request)
    {
        $validated = $request->validated();

        $login = $validated['login']; // email or phone

        // Check if the login is a mobile number or email
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            // It's an email
            //$user = Ouser::where('logemail', $login)->where('role',$role)->where('status','active')->first();
            $user = Ouser::where('logemail', $login)->where('status','active')->first();
        }
        else
        {
            // It's a mobile number
            //$user = Ouser::where('logmobile', $login)->where('role',$role)->where('status','active')->first();
            $user = Ouser::where('logmobile', $login)->where('status','active')->first();
        }
        // dd($user);
        if (!$user) {
            return response()->json(['message' => 'Invalid credentials User Not Found', 'status' => 401], 401);
        }
        else
            $role = $user->role;

        if ( $role == 'user' || $role == 'doctor') {
            // Check if the user exists and verify the password
            $password = $validated['password'];
            if (!$user || !Hash::check($password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials', 'status' => 401], 401);
            }
            else
            {
                $token = $user->createToken('auth_token')->plainTextToken;
                return response()->json(['message' => 'Login Success', 'data' => $user, 'token' => $token, 'status' => 200], 200);
            }
        }
        else
            return response()->json(['message'=>'Invalid Credentials Access','status' => 402], 402);

        // Generate a token for the user // createToken('auth_token') is used to create a token for the user

    }

    public function adlogin(LoginOuserRequest $request)
    {
        $validated = $request->validated();
        //dd($validated);
        //$role = $validated['role'];
        $login = $validated['login']; // email or phone


        // Check if the login is a mobile number or email
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            // It's an email
            //$user = Ouser::where('logemail', $login)->where('role',$role)->where('status','active')->first();
            $user = Ouser::where('logemail', $login)->where('status','active')->first();

        } else {
            // It's a mobile number
            $user = Ouser::where('logmobile', $login)->where('status','active')->first();
            //return response()->json(['message' => 'Login','data'=>$user, 'status' => 200], 200);
        }

        if (!$user) {
            return response()->json(['message' => 'Invalid credentials User Not Found', 'status' => 401], 401);
        }
        else
            $role = $user->role;

        if ($role == 'admin') {
            // Check if the user exists and verify the password
            $password = $validated['password'];
            if (!$user || !Hash::check($password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials Username/Password', 'status' => 401], 401);
            }
            else
            {
                $token = $user->createToken('auth_token')->plainTextToken;
                return response()->json(['message' => 'Login Success', 'data' => $user, 'token' => $token, 'status' => 200], 200);
            }
        }
        else
            return response()->json(['message'=>'Invalid Credentials Access','status' => 402], 402);

    }


    /** Display the specified resource. */
    //Profile
    public function profile(Request $request)
    {
        $ouser = $request->user();
        return response()->json(['message' => 'Profile', 'data' => $ouser, 'status' => 200]);
    }

    // Show all Admin Profile
    public function alladmin()
    {
        $data = Ouser::where('role', 'admin')->get();
        return response()->json(['message' => 'All Admins', 'data' => $data, 'status' => 200]);
    }


    public function show(Ouser $ouser)
    {
        //dd(request()->bearerToken());

        // Check if the user is authenticated
        // Validate the token
        if (!request()->bearerToken()) {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }
        $data = Ouser::find($ouser->id);
        /*$data = Ouser::select('ousers.*', 'personal_access_tokens.token as token')
            ->join('personal_access_tokens', 'ousers.id', '=', 'personal_access_tokens.tokenable_id')
            ->where('personal_access_tokens.token', request()->bearerToken())
            ->first(); */

        return response()->json(['message' => 'Profile', 'data' => $data, 'status' => 200]);
    }

    public function store(StoreOuserRequest $request)
    {
        $validated = $request->validated();
        if (!$validated) {
            return response()->json(['message' => 'Validation failed Email or Mobile already Exists','data'=>$validated, 'status' => 422], 422);
        }

        //$validated['password'] = bcrypt($validated['password']);
        $validated['password'] = Hash::make($validated['password']);
        $validated['smsmobile'] = $validated['ccode'] . $validated['logmobile'];
        //dd($validated);
        // Token during signup
        $validated['remember_token'] = \Illuminate\Support\Str::random(60);  // fillable
        $validated['imgpath'] = 'https://api.obesitybes.com/public/images/ousers/default.png';  // default image path
        $validated['status'] = 'active'; // default status

        try {
            $insertuser = Ouser::create($validated);
            // Generate PDF from Blade view
            $pdf = app('dompdf.wrapper');
            $validated['password'] =  $request->input('password'); // original password for email
            $pdf = Pdf::loadView('pdfs.welcome_pdf', $validated);
            $pdfContent = $pdf->output();
            // Send Thank you Email (HELPER for EMAIL)
            EmailHelper::sendWelcomeEmailWithPdf($validated['logemail'], $validated, $pdfContent);
            $token = $insertuser->createToken('auth_token')->plainTextToken;

            return response()->json(['message' => 'Profile Created', 'status' => 201, 'data' => $validated, 'token' => $token]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                $errorMessage = $e->getMessage();

                if (strpos($errorMessage, 'ousers_logemail_unique') !== false) {
                    //'data'=>$errorMessage, not required to send system error
                    return response()->json(['message' => 'The email address has already been taken.',  'status' => 422], 422);
                } elseif (strpos($errorMessage, 'ousers_logmobile_unique') !== false) {
                    return response()->json(['message' => 'The mobile number has already been taken.', 'status' => 422], 422);
                }
            }
            //else
            //    return response()->json(['message' => 'An error occurred. Unique Field Violation!!', 'status' => 500], 500);
        }
    }


    public function proupdate(UpdateOuserRequest $request,  Ouser $ouser, $id)
    {
        $validated = $request->validated();
        $ouser = Ouser::find($id); // find user by id
        if (!$ouser) {
            return response()->json(['message' => 'User not found', 'status' => 404], 404);
        }
        else
        {
            //$ouser->save();
            $ouser->update($validated);
            return response()->json(['message' => 'Profile Updated', 'data' => $ouser, 'status' => 200]);
        }

    }
    // Update Status of the Users by Admin
    public function updatestatus (Request $request, Ouser $ouser, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:active,inactive',
        ]);
        // Check if the user is updating their own profile
        //$data = Ouser::updated($ouser->id);
        //$ouser->update($validated)); // error

        $ouser = Ouser::find($id); // find user by id
        if (!$ouser) {
            return response()->json(['message' => 'User not found', 'status' => 404], 404);
        }
        else
        {
            $ouser->status = $validated['status'];
            $ouser->save();
            return response()->json(['message' => 'Status Updated', 'data' => $ouser, 'status' => 200]);
        }
    }

    // USER or Doctor Update Profile
    public function myupdate(UpdateOuserRequest $request,  Ouser $ouser, $id)
    {
        $validated = $request->validated();
        $ouser = Ouser::find($id); // find user by id
        if (!$ouser) {
            return response()->json(['message' => 'User not found', 'status' => 404], 404);
        }
        else
        {
            //$ouser->save();
            $ouser->update($validated);
            return response()->json(['message' => 'Profile Updated', 'data' => $ouser, 'status' => 200]);
        }

    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|max:15|confirmed',
        ]);

        // Check if the user is authenticated
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }

        // Update the user's password
        $ouser = $request->user();
        //$ouser->password = bcrypt($validated['password']);
        $ouser->password = Hash::make($validated['password']);
        $ouser->save();

        return response()->json(['message' => 'Password updated successfully', 'status' => 200]);
    }

    public function updateforgotPassword(Request $request)
    {

        // dd($request->all());

        $validated = $request->validate([
            'user_id' => 'required|exists:ousers,id',
            'password' => 'required|string|min:8|max:15|confirmed',
        ]);
        // dd($validated['password']);

        // Check if the user is authenticated
        $ouser = Ouser::find($validated['user_id']);
        if (!$ouser) {
            return response()->json(['message' => 'User not found', 'status' => 401], 401);
        }

        // Update the user's password
        // $ouser = $request->user();
        //$ouser->password = bcrypt($validated['password']);
        $ouser->password = Hash::make($validated['password']);
        $ouser->save();

        DB::table('password_reset_tokens')
            ->where('email', $ouser->logemail)
            ->delete(); // Delete the token after password reset

        return response()->json(['message' => 'Password updated successfully', 'status' => 200]);

    }

    // Update profile picture from Web and Mobile
    public function profilepic(ProfilepicRequest $request)
    {
        // Validate the request
        $validated = $request->validated();
        // Check if the user is authenticated
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }
        // Check if the request has a file
        if ($request->hasFile('profilepic')) {
            $file = $request->file('profilepic');
            $filename = time() . '.' . $file->getClientOriginalExtension();
             $destinationPath = public_path('/images/profileimg/');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move(public_path('images/profileimg'), $filename);
            // Update the user's profile picture path
            $ouser = $request->user();
            $ouser->imgpath = 'https://api.obesitybes.com/public/images/profileimg/' . $filename;
            $ouser->save();
            return response()->json(['message' => 'Profile picture updated successfully', 'data' => $ouser, 'status' => 200]);
        } else
            // If no file is uploaded, return an error response
            return response()->json(['message' => 'No file uploaded', 'status' => 400], 400);

    }

    // Now Update Profile Picture from Web and Mobile
    public function updateProfilePic(ProfilepicUpRequest $request)
    {
        //dd($request->all());
        // Validate the request
        $validated = $request->validated();

        // Check if the user is authenticated
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }

        $ouser = Ouser::find($validated['user_id']);
            if (!$ouser) {
                return response()->json(['message' => 'User not found', 'status' => 401], 401);
            }
            if($ouser->imgpath != $validated['profilepicup'] && $validated['profilepicup'] != null){
                $updateImagePath =  'https://api.obesitybes.com/public/images/profileimg/'.$validated['profilepicup'];
            }
            else{
                if($ouser->imgpath == null){
                    $updateImagePath = 'https://api.obesitybes.com/public/images/ousers/default.png'; // default image path
                }
                $updateImagePath = $ouser->imgpath;
            }
            $ouser->imgpath = $updateImagePath;

            // Update the user's profile picture path
            $ouser->save();

            return response()->json(['message' => 'Profile picture updated successfully', 'data' => $ouser, 'status' => 200]);

    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy($ouser)
    {
        $user = Ouser::find($ouser);
        if (!$user) {
            return response()->json(['message' => 'User not found', 'status' => 404], 404);
        }
        $user->delete();
        return response()->json(['message' => 'Profile Deleted', 'status' => 200]);
    }

    // Logout from Web and Mobile and remove token of the user
    public function logout(Request $request)
    {
        // Revoke the token that was used to authenticate the current request
        //dd("here");
        if ($request->user())
        {
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Logged out', 'status' => 200]);
        }
        else
        {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }
    }
 /*   public function logoutOLD(Request $request, $id)
    {
        // Revoke the token that was used to authenticate the current request
        $user = Ouser::find($id); //$request->user();
        //dd($user);
        if ($user) {
            $user->tokens()->delete();
        } else {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }
        return response()->json(['message' => 'Logged out', 'status' => 200]);
    }

    public function logout1(Request $request)
    {
        // Revoke the token that was used to authenticate the current request
        //dd("here");
        if ($request->user())
        {
            $request->user()->tokens()->delete();
            return response()->json(['message' => 'Logged out', 'status' => 200]);
        }
        else
        {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }
    }
 */
   // WEB DASHBOARD and WEB COUNTs
    public function webcount()
    {
        $count = Ouser::where('role', 'user')->count();
        $data [] = [
            'title' => 'Registered Users',
            'count' => $count,
        ];
        $data [] = [
            'title' => 'Doctors',
            'count' => Ouser::where('role', 'doctor')->count(),
        ];
        $data [] = [
            'title' => 'Experts',
            'count' => "20+", //Ouser::where('role', 'expert')->count(),
        ];
        $data [] = [
            'title' => 'Cumulative Years of Experience',
            'count' => '100+',
        ];

        return response()->json(['message' => 'Web Count', 'data' => $data, 'status' => 200]);
    }

    // My Dashboard APIs
    public function mydashboard(Request $request)
    {
        // Check if the user is authenticated
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }
        $ouser = $request->user();
        $data['profile'] = [
            'id' => $ouser->id,
            'hight' => $ouser->myhight,
            'weight' => $ouser->myweight,
            'bmi' => $ouser->mybmi,
            'category' => $ouser->bmicat,
            'calory' => $ouser->mycalory
        ];
        // Collect data from My7Steps
        //$data['my7steps'] = $ouser->my7steps()->count(); // Assuming you have a relationship defined in Ouser model

        $data['my7steps'] = My7step::selectRaw("
    SUM(sugary_drinks = 'Yes') AS SYesCount,
    SUM(sugary_drinks = 'No') AS SNoCount,
    SUM(exercise = 'Yes') AS ExYesCount,
    SUM(exercise = 'No') AS ExNoCount,
    SUM(screentime = 'Yes') AS STYesCount,
    SUM(screentime = 'No') AS STNoCount,
    SUM(meals = 'Yes') AS MYesCount,
    SUM(meals = 'No') AS MNoCount,
    SUM(treatment = 'Yes') AS TYesCount,
    SUM(treatment = 'No') AS TNoCount,
    SUM(fruitveg = 'Yes') AS FVYesCount,
    SUM(fruitveg = 'No') AS FVNoCount,
    SUM(sleep = 'Yes') AS SleepYesCount,
    SUM(sleep = 'No') AS SleepNoCount,
    COUNT(*) AS Total
")->where('user_id', $ouser->id)->first();

        // DB Query
        /*   $data['my7steps'] = DB::table('my7steps')
               ->select(
                   DB::raw("SUM(sugary_drinks = 'Yes') AS SYesCount"),
                   DB::raw("SUM(sugary_drinks = 'No') AS SNoCount"),
                   DB::raw("SUM(exercise = 'Yes') AS ExYesCount"),
                   DB::raw("SUM(exercise = 'No') AS ExNoCount"),
                   DB::raw("SUM(screentime = 'Yes') AS STYesCount"),
                   DB::raw("SUM(screentime = 'No') AS STNoCount"),
                   DB::raw("SUM(meals = 'Yes') AS MYesCount"),
                   DB::raw("SUM(meals = 'No') AS MNoCount"),
                   DB::raw("SUM(treatment = 'Yes') AS TYesCount"),
                   DB::raw("SUM(treatment = 'No') AS TNoCount"),
                   DB::raw("SUM(fruitveg = 'Yes') AS FVYesCount"),
                   DB::raw("SUM(fruitveg = 'No') AS FVNoCount"),
                   DB::raw("SUM(sleep = 'Yes') AS SleepYesCount"),
                   DB::raw("SUM(sleep = 'No') AS SleepNoCount"),
                   DB::raw("COUNT(*) AS Total")
               )
               ->where('user_id', $ouser->id)
               ->first();  */

        // Bring the Data from Bmi
        $data['bmiDQ'] = DB::table('bmis')
            ->select(
                DB::raw("AVG(weight) AS AvgWeight"),
                DB::raw("AVG(height) AS AvgHeight"),
                DB::raw("AVG(bmi) AS AvgBmi"),
                DB::raw("AVG(calory) AS AvgCalory")
            )
            ->where('user_id', $ouser->id)
            ->orderBy('recorded_at', 'asc') // Order by BMI in descending order
            ->first();

        $data['bmiEM'] = Bmi::where('user_id', $ouser->id)
            ->orderBy('recorded_at', 'asc') // Order by BMI in descending order
            ->get();
        //->take(5) // Get the last 5 records
        //->get(['weight', 'height', 'bmi', 'category', 'calory', 'recorded_at']);


        return response()->json(['message' => 'My Dashboard', 'data' => $data, 'status' => 200]);
    }

    // Portal Dashboard APIs
    public function portaldashboard(Request $request)
    {
        // Check if the user is authenticated
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthorized', 'status' => 401], 401);
        }

        //$ouser = $request->user();

        $data['total'] = Ouser::count(); // Total users
        $data['totalusers'] = Ouser::where('role', 'user')->count();
        $data['totaldoctors'] = Ouser::where('role', 'doctor')->count();
        $data['Total7steps'] = My7step::count(); // Total My7Steps records
        $data['TotalQA'] = Qansjson::count(); // Total Questions answered

        $data['WeeklyUsers'] = Ouser::where('created_at', '>=', now()->subDays(7))
            ->selectRaw("DAYNAME(created_at) as weekday, COUNT(*) as total_users")
            ->groupByRaw("DAYNAME(created_at)")
            ->get();

        $data['WeekUsrReg'] = Ouser::where('created_at', '>=', now()->subDays(7))
            ->selectRaw("DATE(created_at) as date, COUNT(*) as total_users")
            ->groupByRaw("DATE(created_at)")
            ->get(); // Users created in the last 7 days with date and total users

        $data['MonthlyUsers'] = Ouser::where('created_at', '>=', now()->subDays(30))->count(); // Users created in the last 30 days
        $data['MonthlyQA'] = Qansjson::where('created_at', '>=', now()->subDays(30))->count(); // Questions answered in the last 30 days

        $data['MonthQA'] = Qansjson::selectRaw("MONTHNAME(created_at) as month, COUNT(*) as total_respondents")
            ->groupByRaw("MONTHNAME(created_at)")
            ->get(); // Questions answered in the current month with month name and total respondents


        return response()->json(['message' => 'Portal Dashboard', 'data' => $data, 'status' => 200]);
    }

} // End of Class
