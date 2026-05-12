<div class="header">
    <div class="row justify-content-end">
        <div class="col-auto">
            <ul class="list-unstyled list-inline navigation">
                <li>
                    <form action="{{ asset('logout') }}" method="post"
                          onsubmit="return confirm('{{ __('dashboard.message.logout_confirm') }}');">
                        @csrf
                        <input type="hidden" name="_method" value="delete">
                        <button type="submit" class="log-out">
                            {{ __('dashboard.screen.common.logout_button') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
