<?php

namespace App\Http\Controllers\Frontend\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use DB;
use Carbon\Carbon;
use App\Notifications\ForgortPasswordEmail;
use App\Models\User;

class ForgotPasswordController extends Controller
{
  /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

  use SendsPasswordResetEmails;


  public function showLinkRequestForm()
  {

    return view('frontend.auth.resetPasswordFormToEmail');
  }

  /**
   * Write code on Method
   *
   * @return response()
   */

  public function submitForgetPasswordForm(Request $request)
  {
    $request->validate([
      'email' => 'required|email|exists:users',
    ], [
      'email.exists' => 'The email does not match our records.'
    ]);

    $existinguser = User::where('email', $request->email)->first();

    if ($existinguser) {
      $existingToken = DB::table('password_reset_tokens')->where('email', $request->email)->first();

      if ($existingToken) {
        $token = Str::random(64);
        DB::table('password_reset_tokens')->where('email', $request->email)->update([
          'token' => $token,
          'created_at' => Carbon::now()
        ]);
      } else {
        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
          'email' => $request->email,
          'token' => $token,
          'created_at' => Carbon::now()
        ]);
      }
      $name = $existinguser->first_name . ' ' . $existinguser->last_name;
      $emailArr = [
        'email' => $request->email,
        'link' => env('APP_URL') . 'reset-password/' . $token,
        'name' => $name,
      ];

      $existinguser->notify(new ForgortPasswordEmail($emailArr));

      return response()->json([
        'success' => true,
        'message' => 'We have e-mailed your password reset link!',
      ]);
    }
    return response()->json([
      'success' => false,
      'message' => 'The email does not match our records.',
      'errors' => [
        'email' => ['The email does not match our records.']
      ]
    ], 422);
  }

  /**
   * Write code on Method
   *
   * @return response()
   */
  public function showResetPasswordForm($token)
  {

    $emailER =  DB::table('password_reset_tokens')->where(['token' => $token])->first();
    if (!empty($emailER)) {
      $email = $emailER->email;
    } else {
      $email = '';
    }
    return view('frontend.auth.forgotPassword', compact('token', 'email'));
  }

  /**
   * Write code on Method
   *
   * @return response()
   */

  public function submitResetPasswordForm(Request $request)
  {
    // Validate input data
    $validated = $request->validate([
      'password' => 'min:8|required_with:repeatPassword|same:repeatPassword',
      'repeatPassword' => 'min:8'
    ]);
    $updatePassword = DB::table('password_reset_tokens')
      ->where([
        'email' => $request->email,
        'token' => $request->token
      ])
      ->first();
    if (!$updatePassword) {
      return response()->json([
        'status' => 'error',
        'message' => 'Invalid token!'
      ], 400);
    }
    User::where('email', $request->email)->update([
      'password' => Hash::make($request->password)
    ]);
    DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();

    return response()->json([
      'status' => 'success',
      'message' => 'Your password has been changed successfully.'
    ]);
  }
}
