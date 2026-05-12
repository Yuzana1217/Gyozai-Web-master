<div class="dashboard-sidebar">
    <div class="main-logo">
        <img src="{{ asset('assets/images/login-logo.png') }}" alt="Gyozai Logo">
    </div>

    <ul class="list-unstyled menu-list">
        <li class="{{ Request::is('factory/*') || Request::is('factory') ? 'active' : '' }}">
            <a href="{{ route('factory.stock.list') }}">
                {{ __('sidebar.menu.factory_stock') }}
            </a>
        </li>
        <li class="{{ Request::is('shop_stocks/*') || Request::is('shop_stocks') ? 'active' : '' }}">
            <a href="{{ route('shop_stocks.list') }}">
                {{ __('sidebar.menu.shop_stock') }}
            </a>
        </li>
        <li class="{{ Request::is('factory_send/*') || Request::is('factory_send') ? 'active' : '' }}">
            <a href="{{ route('factory.send.list') }}">
                {{ __('sidebar.menu.send') }}
            </a>
        </li>
        <li class="{{ Request::is('deliveries/*') || Request::is('deliveries') ? 'active' : '' }}">
            <a href="{{ route('deliveries.list') }}">
                {{ __('sidebar.menu.delivery_status') }}
            </a>
        </li>
        <li class="{{ Request::is('discard/*') || Request::is('discard') ? 'active' : '' }}">
            <a href="{{ route('discard.list') }}">
                {{ __('sidebar.menu.discard_list') }}
            </a>
        </li>
        <li class="{{ Request::is('items/*') || Request::is('items') ? 'active' : '' }}">
            <a href="{{ route('items.list') }}">
                {{ __('sidebar.menu.item_management') }}
            </a>
        </li>
        <li class="{{ Request::is('bases/*') || Request::is('bases') ? 'active' : '' }}">
            <a href="{{ route('base.list') }}">
                {{ __('sidebar.menu.base_management') }}
            </a>
        </li>
    </ul>
</div>
