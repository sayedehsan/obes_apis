<?php
namespace App\Services;

use App\Models\Ouser;
//use App\Models\Bmi;


class UpdateProfileBmiCaloryService
{
    public function updateProfile($userId, array $profileData )  //, array $bmiData)
    {
        // update required only fields in Ouser profile
        //$profile = Ouser::where('id', $userId)->firstOrFail();
        $ouser = Ouser::findOrFail($userId);
        //dd($userId, $ouser, $profileData);

        $profile = $ouser->update($profileData);

        //$bmi = Bmi::where('user_id', $userId)->firstOrFail();
        //$bmi->update($bmiData);


        return [
            'profile' => $profile
            //'bmi' => $bmi,
            //'calory' => $calory,
        ];
    }
}
