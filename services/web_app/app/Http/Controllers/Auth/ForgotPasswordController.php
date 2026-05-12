<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MailServiceInterface;
use Throwable;

class ForgotPasswordController extends Controller
{

    private $mailService;

    public function __construct(
        MailServiceInterface $mailService
    ) {
        $this->mailService = $mailService;
    }

    /*
     * パスワードをメールで送るリクエスト要求を処理します
     */
    public function sendMail(Request $request)
    {
        if ($request->ajax()) {
            try {
                $this->mailService->sendPassword();
                return response()->json('', 200);
            } catch (Throwable $throwable) {
                return response()->json('', 403);
            }
        }

        return response()->json('Method Not Allowed', 405);
    }

}
