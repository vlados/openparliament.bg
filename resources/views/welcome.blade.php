<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OpenParliament.bg - Законодателна прозрачност</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <h1 class="text-xl font-semibold">OpenParliament.bg</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('analysis') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        Пълен анализ
                    </a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                                Вход
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 text-white hover:bg-indigo-700 px-4 py-2 rounded-md text-sm font-medium">
                                    Регистрация
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="bg-white px-6 py-32 lg:px-8">
        <div class="mx-auto max-w-5xl text-base/7 text-gray-700">
            <p class="text-base/7 font-semibold text-indigo-600">Пътна карта</p>
            <h1 class="mt-2 text-4xl font-semibold tracking-tight text-pretty text-gray-900 sm:text-5xl">Законодателна прозрачност в България</h1>
            <p class="mt-6 text-xl/8">Технически и стратегически анализ за създаване на платформа за граждански мониторинг - решение на проблема с непрозрачността и сложността на законодателния процес в България.</p>
            
            <div class="mt-10 max-w-4xl text-gray-600">
                <p>В основата на всяко функциониращо демократично общество лежи принципът на информираното съгласие. В България обаче този фундамент е системно ерозиран от непрозрачността на законодателния процес. Проблемът, че българският гражданин няма представа какво се приема като промени в законодателството, не е просто неудобство - той е симптом на по-дълбока, системна недостатъчност на демократичната инфраструктура.</p>
                
                <ul role="list" class="mt-8 max-w-xl space-y-8 text-gray-600">
                    <li class="flex gap-x-3">
                        <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="mt-1 size-5 flex-none text-indigo-600">
                            <path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" fill-rule="evenodd" />
                        </svg>
                        <span><strong class="font-semibold text-gray-900">10% доверие в честността на изборите.</strong> България се нарежда на последно място в света според Gallup (2023). Този показател е шест пъти по-нисък от средния за ЕС.</span>
                    </li>
                    <li class="flex gap-x-3">
                        <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="mt-1 size-5 flex-none text-indigo-600">
                            <path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" fill-rule="evenodd" />
                        </svg>
                        <span><strong class="font-semibold text-gray-900">7 избора за 4 години.</strong> Безпрецедентна политическа нестабилност след 2021 г. прави проследяването на законодателната приемственост почти невъзможно.</span>
                    </li>
                    <li class="flex gap-x-3">
                        <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="mt-1 size-5 flex-none text-indigo-600">
                            <path d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" fill-rule="evenodd" />
                        </svg>
                        <span><strong class="font-semibold text-gray-900">ParlaMint корпус.</strong> Съществува готов академичен ресурс с анотирани парламентарни дебати от 2015 г., който решава най-сложните технически предизвикателства.</span>
                    </li>
                </ul>
                
                <p class="mt-8">Официалният портал parliament.bg, който би трябвало да бъде мост между законодателите и гражданите, често функционира като бариера. Неговата структура е определена като "много трудна за използване", което превръща търсенето на информация в изпитание дори за мотивираните граждани.</p>
                
                <h2 class="mt-16 text-3xl font-semibold tracking-tight text-pretty text-gray-900">Визията: Софтуер като инструмент за граждански контрол</h2>
                <p class="mt-6">Предложеният проект надхвърля създаването на обикновен агрегатор на информация. Целта е да се изгради мощен инструмент за граждански контрол, който да демистифицира законодателния процес и да отговори на три фундаментални въпроса за всяка законодателна промяна:</p>
                
                <figure class="mt-10 border-l border-indigo-600 pl-9">
                    <blockquote class="font-semibold text-gray-900">
                        <p>"Какво точно се е променило? Кой е отговорен за промяната? Защо е направена - какви аргументи са изложени в дебатите?"</p>
                    </blockquote>
                    <figcaption class="mt-6 flex gap-x-4">
                        <div class="text-sm/6"><strong class="font-semibold text-gray-900">Основни въпроси</strong> – на които платформата ще дава ясни отговори</div>
                    </figcaption>
                </figure>
                
                <p class="mt-10">Платформата ще трансформира пасивния и объркан наблюдател в информиран и активен участник в демократичния процес. Тя ще бъде незаменим ресурс за журналисти, неправителствени организации, академични изследователи и активни граждани.</p>
            </div>
            
            <figure class="mt-16 mx-auto max-w-4xl">
                <img src="{{ Vite::asset('resources/images/parliament-building.jpg') }}" alt="Народно събрание" class="w-full rounded-xl bg-gray-50 object-cover shadow-lg" />
                <figcaption class="mt-4 flex gap-x-2 text-sm/6 text-gray-500">
                    <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="mt-0.5 size-5 flex-none text-gray-300">
                        <path d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd" fill-rule="evenodd" />
                    </svg>
                    Парламентарната зала на Народното събрание на Република България
                </figcaption>
            </figure>
            
            <div class="mt-16 max-w-4xl text-gray-600">
                <h2 class="text-3xl font-semibold tracking-tight text-pretty text-gray-900">Техническа архитектура на решението</h2>
                <p class="mt-6">Проектът комбинира няколко ключови технологични компонента за постигане на целите си:</p>
                
                <h3 class="text-2xl font-semibold tracking-tight text-gray-900 mt-8">Тръбопровод за данни</h3>
                <p class="mt-4">Автоматизиран процес, който събира, почиства и структурира информация от първичните източници - parliament.bg, Държавен вестник и корпуса ParlaMint. Използва се модулен подход с Python, BeautifulSoup и специализирани парсъри за различните формати.</p>
                
                <h3 class="text-2xl font-semibold tracking-tight text-gray-900 mt-8">Двигател за сравнение на версии</h3>
                <p class="mt-4">Уникална функционалност, която идентифицира точните промени между различните версии на законопроектите. Това е ключовата иновация, която липсва в много международни аналози и представлява основното конкурентно предимство.</p>
                
                <h3 class="text-2xl font-semibold tracking-tight text-gray-900 mt-8">Евристично свързване на дебати с промени</h3>
                <p class="mt-4">Използвайки техники за обработка на естествен език и хронологичен анализ, системата свързва конкретните законодателни промени с релевантните изказвания от парламентарните дебати, предоставяйки контекст и обосновка.</p>
                
                <p class="mt-8">Крайната цел на проекта надхвърля поддържането на самата платформа. Дългосрочната визия е да се предизвика системна промяна в начина, по който законодателната власт в България комуникира с обществото.</p>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gray-50">
        <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Готови да започнем?</h2>
                <p class="mx-auto mt-6 max-w-xl text-lg leading-8 text-gray-600">
                    Присъединете се към инициативата за по-прозрачна и отчетна демокрация в България.
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            Започнете сега
                        </a>
                    @endif
                    <a href="{{ route('analysis') }}" class="text-sm font-semibold leading-6 text-gray-900">
                        Научете повече <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>