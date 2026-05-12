<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

use App\Services\AuthServiceInterface;

class SessionController extends Controller
{

    private $authService;

    public function __construct(AuthServiceInterface $authService)
    {
        $this->middleware('guest')->except('destroy');
        $this->authService = $authService;
    }

    /*
     * ログイン画面を表示します
     */
    public function create()
    {
        return view('auth.login');
    }

    /*
     * ログインリクエスト要求を処理します
     */
    public function store(Request $request)
    {
        // ログインリクエストを検証します
        $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'login_id.required' => __('auth.message.login_id.required'),
            'password.required' => __('auth.message.password.required'),
        ]);

        // データベースに有効なユーザーがいることを確認します
        $credentials = $request->only('login_id', 'password');
        $userLogin = $this->authService->isValidUser($credentials);

        // ユーザーがいる、ログイン成功セッションを設定、ダッシュボードへのリダイレクト
        if ($userLogin) {
            $request->session()->regenerate();

            $request->session()->put([
                'auth' => [
                    'logged_in' => true,
                    'user' => $userLogin['login_id']
                ]
            ]);

            return redirect()->route('factory.stock.list');
        }

        // ユーザーがいる、ログイン失敗セッションを設定、ログイン画面へのリダイレクト
        $request->session()->put([
            'auth' => [
                'logged_in' => false,
                'user' => null
            ]
        ]);

        throw ValidationException::withMessages([
            'login_id' => [__('auth.message.failed')],
        ]);
    }

    /*
     * ログインリクエスト要求を処理します。
     */
    public function destroy(Request $request)
    {
        $request->session()->put([
            'auth' => [
                'logged_in' => false,
                'user' => null
            ]
        ]);

        return redirect()->route('login');
    }

}
