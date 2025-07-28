<?php

namespace App\Helpers;

use App\Models\RegionalAssociation;
use App\Models\Club;
use App\Models\User;
use App\Models\DcbAdmins;

class CommonHelper
{
    public static function isDCBAdmin($user)
    {
        // Check if user is a DCB Admin based on role ID
        if ($user->role_id !== 2) {
            return false;
        }

        // Check if user exists in the DcbAdmins table
        return DcbAdmins::where('loginid', $user->user_id)->exists();
    }

    public static function isRegionalAssociationAdmin($user)
    {

        if ($user->role_id !== 3) {
            return false;
        }

        // Check if user exists in the Regional Association table
        return RegionalAssociation::where('loginid', $user->user_id)->exists();

    }

    public static function isClubAdmin($user)
    {
        if ($user->role_id !== 4) {
            return false;
        }
        // Check if user exists in the Regional Association table
        return Club::where('loginid', $user->user_id)->exists();
    }






    public static function getClubAdminEmail($club_id)
    {
        $club = Club::where('id', $club_id)->first();
        if (!$club) {
            return null;
        }

        $clubUser = User::where('user_id', $club->loginid)->first();
        return $clubUser ? $clubUser->email : null;
    }

    public static function getRegionalAssociationAdminEmail($association_id)
    {
        $association = RegionalAssociation::where('id', $association_id)->first();
        if (!$association) {
            return null;
        }

        $associationUser = User::where('user_id', $association->loginid)->first();
        return $associationUser ? $associationUser->email : null;
    }
}
