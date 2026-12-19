@php /** @var \Whitecube\LaravelCookieConsent\CookiesRegistrar $cookies */@endphp
<style id="cookie-consent-manage-styles" data-cookie-consent-manage>
    {!! file_get_contents(LCC_ROOT . '/dist/style.css') !!}
</style>
<aside id="cookies-policy-manage" class="cookiesManage" aria-label="@lang('cookieConsent::cookies.manage')">
    <button type="button" class="cookiesManage__backdrop" data-manage-close aria-label="@lang('cookieConsent::cookies.cancel')"></button>
    <section class="cookiesManage__dialog" role="dialog" aria-modal="true" aria-labelledby="cookies-policy-manage-title" tabindex="-1">
        <header class="cookiesManage__header">
            <h2 id="cookies-policy-manage-title" class="cookies__title">@lang('cookieConsent::cookies.manage')</h2>
            <button type="button" class="cookiesManage__close" data-manage-close aria-label="@lang('cookieConsent::cookies.cancel')">&times;</button>
        </header>

        <form action="{{ route('cookieconsent.accept.configuration') }}" method="post" class="cookiesManage__form" data-manage-form>
            @csrf
            <div class="cookiesManage__body">
                <nav class="cookiesManage__tabs" role="tablist" aria-label="@lang('cookieConsent::cookies.manage')" aria-orientation="vertical">
                    @foreach($cookies->getCategories() as $category)
                        <button type="button" class="cookiesManage__tab" id="cookies-policy-manage-tab-{{ $loop->index }}" role="tab" aria-controls="cookies-policy-manage-panel-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-manage-tab="{{ $loop->index }}">
                            {{ $category->title }}
                        </button>
                    @endforeach
                </nav>

                <div class="cookiesManage__panels">
                    @foreach($cookies->getCategories() as $category)
                        <section class="cookiesManage__panel" id="cookies-policy-manage-panel-{{ $loop->index }}" role="tabpanel" aria-labelledby="cookies-policy-manage-tab-{{ $loop->index }}" data-manage-panel="{{ $loop->index }}" @if(! $loop->first) hidden @endif>
                            <div class="cookiesManage__category">
                                <div>
                                    <h3>{{ $category->title }}</h3>
                                    @if($category->description)
                                    <p class="cookies__info">{{ $category->description }}</p>
                                    @endif
                                </div>
                                <label class="cookiesManage__switch" for="cookies-policy-manage-toggle-{{ $loop->index }}">
                                    @if($category->key() === 'essentials')
                                        <input type="hidden" name="categories[]" value="{{ $category->key() }}" />
                                    @endif
                                    <input type="checkbox" name="categories[]" value="{{ $category->key() }}" id="cookies-policy-manage-toggle-{{ $loop->index }}" role="switch" aria-label="{{ $category->title }}" @checked($preferences[$category->key()] ?? false) @if($category->key() === 'essentials') disabled @endif />
                                    <span aria-hidden="true"></span>
                                </label>
                            </div>

                            <ul class="cookiesManage__definitions cookies__definitions">
                                @foreach($category->getCookies() as $cookie)
                                    <li class="cookiesManage__cookie cookies__cookie">
                                        <div>
                                            <strong class="cookies__name">{{ $cookie->name }}</strong>
                                            <span class="cookies__duration">{{ Carbon\Carbon::now()->diffForHumans(Carbon\Carbon::now()->addMinutes($cookie->duration), true) }}</span>
                                        </div>
                                        @if($cookie->description)
                                            <p class="cookies__description">{{ $cookie->description }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>
            </div>

            <footer class="cookiesManage__actions">
                @if($policy)
                    <div class="cookies__intro cookiesManage__policy">@lang('cookieConsent::cookies.link', ['url' => $policy])</div>
                @endif
                <div class="cookiesManage__buttons">
                    <button type="button" class="cookiesManage__cancel cookiesBtn__link" data-manage-close>@lang('cookieConsent::cookies.cancel')</button>
                    <button type="submit" class="cookiesManage__save cookiesBtn__link">@lang('cookieConsent::cookies.save')</button>
                </div>
            </footer>
        </form>
    </section>
</aside>
