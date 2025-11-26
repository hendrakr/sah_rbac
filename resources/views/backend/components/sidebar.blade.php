<div class="vertical-menu">
    <div data-simplebar class="h-100">

        @php
            use App\Helpers\MenuHelper;
            $menus = MenuHelper::sidebar();
        @endphp

        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <li class="menu-title" data-key="t-menu">Menu</li>

                @foreach($menus as $m)

                    {{-- SINGLE ITEM --}}
                    @if($m['show'] && empty($m['children']))
                        <li>
                            <a href="{{ route($m['route']) }}" class="waves-effect">
                                <i class="{{ $m['icon'] }}"></i>
                                <span>{{ $m['title'] }}</span>
                            </a>
                        </li>
                    @endif

                    {{-- MENU WITH CHILDREN --}}
                    @if($m['show'] && !empty($m['children']))
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="{{ $m['icon'] }}"></i>
                                <span>{{ $m['title'] }}</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">

                                @foreach($m['children'] as $c)
                                    @if($c['show'])
                                        <li>
                                            <a href="{{ route($c['route']) }}">
                                                {{ $c['title'] }}
                                            </a>
                                        </li>
                                    @endif
                                @endforeach

                            </ul>
                        </li>
                    @endif

                @endforeach

            </ul>
        </div>

    </div>
</div>
