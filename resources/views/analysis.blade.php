<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Пълен анализ - OpenParliament.bg</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="text-xl font-semibold text-gray-900 hover:text-indigo-600">
                            OpenParliament.bg
                        </a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        Начало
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

    <!-- Table of Contents Navigation -->
    <div class="bg-gray-50 border-b">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex space-x-8 overflow-x-auto">
                <a href="#section-1" class="whitespace-nowrap text-sm font-medium text-gray-600 hover:text-indigo-600">
                    1. Проблем
                </a>
                <a href="#section-2" class="whitespace-nowrap text-sm font-medium text-gray-600 hover:text-indigo-600">
                    2. Техническо решение
                </a>
                <a href="#section-3" class="whitespace-nowrap text-sm font-medium text-gray-600 hover:text-indigo-600">
                    3. Архитектура
                </a>
                <a href="#section-4" class="whitespace-nowrap text-sm font-medium text-gray-600 hover:text-indigo-600">
                    4. Продуктова стратегия
                </a>
                <a href="#section-5" class="whitespace-nowrap text-sm font-medium text-gray-600 hover:text-indigo-600">
                    5. Риск анализ
                </a>
                <a href="#section-6" class="whitespace-nowrap text-sm font-medium text-gray-600 hover:text-indigo-600">
                    6. Реализация
                </a>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white">
        <div class="mx-auto max-w-6xl px-6 py-16 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-16">
                <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
                    Пълен анализ за законодателна прозрачност
                </h1>
                <p class="mt-6 text-xl leading-8 text-gray-600 max-w-5xl mx-auto">
                    Комплексно изследване на проблема с непрозрачността в българското законодателство и предложение за технологично решение
                </p>
            </div>

            <!-- Section 1: Проблем -->
            <section id="section-1" class="mb-20">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">
                    1. Проблем: Демократичният дефицит в България
                </h2>
                
                <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Кризата на доверието</h3>
                    <p>България се намира в безпрецедентна криза на доверието в демократичните институции. Според най-новите данни от Gallup (2023), само 10% от българите имат доверие в честността на изборите - най-ниският процент в света. За сравнение, средният процент за ЕС е 60%.</p>
                    
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 my-8">
                        <div class="flex">
                            <div class="ml-3">
                                <p class="text-sm text-red-700">
                                    <strong>Алармиращи статистики:</strong>
                                </p>
                                <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
                                    <li>7 избора за 4 години (2021-2024)</li>
                                    <li>10% доверие в изборния процес</li>
                                    <li>Над 60% от гражданите не могат да назоват нито един конкретен закон, приет през последната година</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Структурни проблеми с информационния достъп</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">1.1. Parliament.bg - бариера вместо мост</h4>
                    <p>Официалният портал на Народното събрание, който би трябвало да бъде основният канал за комуникация с гражданите, функционира като техническа бариера:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Навигационен хаос:</strong> Информацията е разпръсната в десетки подсекции без логическа структура</li>
                        <li><strong>Архаична търсачка:</strong> Невъзможност за филтриране по дата, статус или тема</li>
                        <li><strong>Липса на версионен контрол:</strong> Никъде не се показват промените между различните четения</li>
                        <li><strong>Отсъстващ контекст:</strong> Законопроектите са представени като изолирани документи без връзка с дебатите</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">1.2. Медийно покритие - симптоматично</h4>
                    <p>Анализ на медийното покритие на законодателни промени разкрива системни недостатъци:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Фокус върху политическата драма:</strong> 80% от репортажите се концентрират върху политическите конфликти, а не върху съдържанието</li>
                        <li><strong>Липса на детайли:</strong> Рядко се обяснява какво точно се променя в законите</li>
                        <li><strong>Отсъствие на проследяване:</strong> Няма системно проследяване на еволюцията на законопроектите</li>
                    </ul>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Международен контекст</h3>
                    <p>Проблемът с законодателната прозрачност не е уникален за България, но интензитетът му е. Международни примери показват, че технологичните решения могат да трансформират гражданското участие:</p>
                    
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 my-8">
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Успешни международни примери:</strong>
                            </p>
                            <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                                <li><strong>They Vote For You (Австралия):</strong> Увеличение на гражданската ангажираност с 300%</li>
                                <li><strong>OpenStates (САЩ):</strong> Над 2 милиона уникални потребители месечно</li>
                                <li><strong>TheyWorkForYou (Великобритания):</strong> Революционизира парламентарната отчетност</li>
                            </ul>
                        </div>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Последици от непрозрачността</h3>
                    <p>Липсата на достъпна информация за законодателния процес има конкретни и измерими последици:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Демократичен дефицит:</strong> Гражданите не могат да упражняват информиран контрол</li>
                        <li><strong>Корупционни рискове:</strong> Непрозрачността създава среда за лобистки влияния</li>
                        <li><strong>Загуба на легитимност:</strong> Законите се възприемат като наложени отвън</li>
                        <li><strong>Гражданска апатия:</strong> Хората се отказват от участие в демократичния процес</li>
                    </ul>
                </div>
            </section>

            <!-- Section 2: Техническо решение -->
            <section id="section-2" class="mb-20">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">
                    2. Техническо решение: OpenParliament.bg
                </h2>
                
                <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Визия и мисия</h3>
                    <p>OpenParliament.bg е замислен като платформа, която трансформира пасивния наблюдател в информиран участник в демократичния процес. Основната цел е да отговори на три фундаментални въпроса за всяка законодателна промяна:</p>
                    
                    <div class="bg-indigo-50 border-l-4 border-indigo-400 p-6 my-8">
                        <h4 class="font-semibold text-indigo-900 mb-2">Ключови въпроси, на които платформата отговаря:</h4>
                        <ol class="list-decimal list-inside space-y-2 text-indigo-800">
                            <li><strong>Какво точно се е променило?</strong> - Детайлно сравнение между версиите</li>
                            <li><strong>Кой е отговорен за промяната?</strong> - Инициатори, поддръжници, гласувания</li>
                            <li><strong>Защо е направена?</strong> - Аргументи от парламентарните дебати</li>
                        </ol>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Основни функционалности</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">2.1. Интелигентен тръбопровод за данни</h4>
                    <p>Автоматизирана система за събиране и структуриране на информация от множество източници:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Parliament.bg:</strong> Законопроекти, поправки, гласувания</li>
                        <li><strong>Държавен вестник:</strong> Окончателни версии на приетите закони</li>
                        <li><strong>ParlaMint корпус:</strong> Транскрипти на парламентарните дебати</li>
                        <li><strong>Медийни източници:</strong> Анализи и коментари (бъдеща функционалност)</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">2.2. Двигател за сравнение на версии</h4>
                    <p>Уникална функционалност, която представлява основното конкурентно предимство на платформата:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Semantic diff:</strong> Интелигентно разпознаване на смислени промени</li>
                        <li><strong>Визуализация:</strong> Интуитивно представяне на промените</li>
                        <li><strong>Категоризация:</strong> Автоматично класифициране по тип промяна</li>
                        <li><strong>Времева линия:</strong> Проследяване на еволюцията на текста</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">2.3. Евристично свързване на дебати</h4>
                    <p>Продвинати техники за свързване на законодателни промени с релевантни изказвания:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>NLP анализ:</strong> Семантично свързване на текстове</li>
                        <li><strong>Хронологичен анализ:</strong> Временска корелация</li>
                        <li><strong>Тематично групиране:</strong> Автоматично разпознаване на теми</li>
                        <li><strong>Цитатен граф:</strong> Директни препратки и цитати</li>
                    </ul>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Потребителски интерфейс и опит</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">2.4. Интуитивна навигация</h4>
                    <p>Дизайнът на платформата поставя акцент върху достъпността и простотата:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Времева линия:</strong> Хронологично представяне на събитията</li>
                        <li><strong>Интерактивен diff:</strong> Щракване за детайли на всяка промяна</li>
                        <li><strong>Контекстуални подсказки:</strong> Обяснения на законодателните термини</li>
                        <li><strong>Мобилен дизайн:</strong> Оптимизиран за всички устройства</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">2.5. Персонализация и алерти</h4>
                    <p>Системата позволява на потребителите да следят специфични теми и получават известия:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Тематични subscriptions:</strong> Следене на конкретни области</li>
                        <li><strong>Email дайджести:</strong> Седмични резюмета</li>
                        <li><strong>Push нотификации:</strong> Важни промени в реално време</li>
                        <li><strong>RSS фийдове:</strong> Интеграция с други платформи</li>
                    </ul>
                </div>
            </section>

            <!-- Section 3: Архитектура -->
            <section id="section-3" class="mb-20">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">
                    3. Техническа архитектура
                </h2>
                
                <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Общ преглед на системата</h3>
                    <p>Архитектурата на OpenParliament.bg следва принципите на микросервисите и е проектирана за мащабируемост, надеждност и поддръжка.</p>

                    <div class="bg-gray-50 rounded-lg p-6 my-8">
                        <h4 class="font-semibold text-gray-900 mb-4">Основни компоненти:</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-white p-4 rounded border">
                                <h5 class="font-semibold text-indigo-600 mb-2">Data Pipeline</h5>
                                <p class="text-sm text-gray-600">Автоматизирано събиране и обработка на данни</p>
                            </div>
                            <div class="bg-white p-4 rounded border">
                                <h5 class="font-semibold text-indigo-600 mb-2">API Gateway</h5>
                                <p class="text-sm text-gray-600">RESTful API за достъп до данните</p>
                            </div>
                            <div class="bg-white p-4 rounded border">
                                <h5 class="font-semibold text-indigo-600 mb-2">Web Application</h5>
                                <p class="text-sm text-gray-600">React/Laravel базиран frontend</p>
                            </div>
                            <div class="bg-white p-4 rounded border">
                                <h5 class="font-semibold text-indigo-600 mb-2">Analytics Engine</h5>
                                <p class="text-sm text-gray-600">NLP и статистически анализи</p>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Детайлна архитектура по компоненти</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">3.1. Data Pipeline (Python/Scrapy)</h4>
                    <p>Основната система за събиране и обработка на данни:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Web Scrapers:</strong> Специализирани модули за всеки източник</li>
                        <li><strong>Data Validators:</strong> Проверка за качество и пълнота</li>
                        <li><strong>ETL Pipeline:</strong> Extract, Transform, Load процеси</li>
                        <li><strong>Scheduler:</strong> Автоматизирано изпълнение и мониторинг</li>
                    </ul>

                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 my-6">
                        <p class="text-sm text-yellow-700">
                            <strong>Техническо предизвикателство:</strong> Parliament.bg няма стабилен API, което изисква робустни scrapers с error handling и rate limiting.
                        </p>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">3.2. Database Layer (PostgreSQL)</h4>
                    <p>Структурирано съхранение на данните с оптимизации за производителност:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Нормализирана схема:</strong> Избягване на дубликати и непоследователности</li>
                        <li><strong>Full-text search:</strong> PostgreSQL вградени възможности</li>
                        <li><strong>Версиониране:</strong> Git-подобна история на промените</li>
                        <li><strong>Индексиране:</strong> Оптимизирано за честите заявки</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">3.3. API Layer (Laravel/PHP)</h4>
                    <p>RESTful API, което осигурява достъп до данните:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Rate limiting:</strong> Защита срещу злоупотреба</li>
                        <li><strong>Caching:</strong> Redis за често използвани данни</li>
                        <li><strong>Authentication:</strong> JWT tokens за API достъп</li>
                        <li><strong>Documentation:</strong> Автоматично генерирана OpenAPI спецификация</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">3.4. Frontend (Laravel Livewire + Tailwind)</h4>
                    <p>Модерен, реактивен потребителски интерфейс:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Server-side rendering:</strong> По-добра SEO оптимизация</li>
                        <li><strong>Progressive enhancement:</strong> Работи без JavaScript</li>
                        <li><strong>Responsive design:</strong> Мобилен-първи подход</li>
                        <li><strong>Accessibility:</strong> WCAG 2.1 AA съвместимост</li>
                    </ul>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">DevOps и инфраструктура</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">3.5. Deployment Strategy</h4>
                    <p>Облачна инфраструктура с фокус върху надеждност и мащабируемост:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Containerization:</strong> Docker за всички компоненти</li>
                        <li><strong>Orchestration:</strong> Kubernetes за автоматично мащабиране</li>
                        <li><strong>CI/CD:</strong> Автоматизирано тестване и deployment</li>
                        <li><strong>Monitoring:</strong> Prometheus + Grafana за метрики</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">3.6. Сигурност и поддръжка</h4>
                    <p>Всеобхватни мерки за сигурност и надеждност:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>HTTPS everywhere:</strong> SSL/TLS за всички комуникации</li>
                        <li><strong>Input validation:</strong> Защита срещу injection атаки</li>
                        <li><strong>Regular backups:</strong> Автоматично архивиране</li>
                        <li><strong>Error tracking:</strong> Sentry за мониторинг на грешки</li>
                    </ul>
                </div>
            </section>

            <!-- Section 4: Продуктова стратегия -->
            <section id="section-4" class="mb-20">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">
                    4. Продуктова стратегия и бизнес модел
                </h2>
                
                <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Целеви аудитории</h3>
                    <p>OpenParliament.bg е проектиран да обслужва разнообразни потребителски групи, всяка със специфични нужди и начини на използване:</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h4 class="font-semibold text-blue-900 mb-3">Първична аудитория</h4>
                            <ul class="text-blue-800 space-y-1 text-sm">
                                <li>• Журналисти и медийни професионалисти</li>
                                <li>• НПО активисти и граждански организации</li>
                                <li>• Академични изследователи</li>
                                <li>• Политически аналитици</li>
                            </ul>
                        </div>
                        <div class="bg-green-50 p-6 rounded-lg">
                            <h4 class="font-semibold text-green-900 mb-3">Вторична аудитория</h4>
                            <ul class="text-green-800 space-y-1 text-sm">
                                <li>• Активни граждани</li>
                                <li>• Студенти по право и политология</li>
                                <li>• Лобисти и консултанти</li>
                                <li>• Международни наблюдатели</li>
                            </ul>
                        </div>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Фазов план за развитие</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">4.1. Фаза 1: MVP (Месеци 1-6)</h4>
                    <p>Минималният жизнеспособен продукт се фокусира върху основните функционалности:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Базов scraper:</strong> Parliament.bg и Държавен вестник</li>
                        <li><strong>Прост diff engine:</strong> Основни сравнения между версии</li>
                        <li><strong>Уеб интерфейс:</strong> Търсене и преглед на закони</li>
                        <li><strong>Основна навигация:</strong> По дата, заглавие и статус</li>
                    </ul>

                    <div class="bg-indigo-50 border-l-4 border-indigo-400 p-4 my-6">
                        <p class="text-sm text-indigo-700">
                            <strong>Цел на MVP:</strong> Доказване на концепцията и привличане на първите потребители от журналистическата общност.
                        </p>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">4.2. Фаза 2: Enhance (Месеци 7-12)</h4>
                    <p>Разширяване на функционалностите въз основа на обратната връзка:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>ParlaMint интеграция:</strong> Свързване с парламентарни дебати</li>
                        <li><strong>Подобрен NLP:</strong> Семантично свързване на текстове</li>
                        <li><strong>API за разработчици:</strong> Публичен достъп до данните</li>
                        <li><strong>Мобилна оптимизация:</strong> Progressive Web App</li>
                    </ul>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">4.3. Фаза 3: Scale (Година 2+)</h4>
                    <p>Мащабиране и разширяване на обхвата:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Исторически данни:</strong> Архив от 2000 г. насам</li>
                        <li><strong>Предиктивен анализ:</strong> ML модели за прогнозиране</li>
                        <li><strong>Социални функции:</strong> Коментари и дискусии</li>
                        <li><strong>Интеграции:</strong> Медийни платформи и социални мрежи</li>
                    </ul>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Бизнес модел и устойчивост</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">4.4. Модел на финансиране</h4>
                    <p>Дългосрочната устойчивост на проекта се основава на диверсифициран подход към финансирането:</p>
                    
                    <div class="overflow-x-auto my-8">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Източник</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Тип</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Времеви хоризонт</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Очакван дял</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Грантове (ЕС, НФ)</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Начално финансиране</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">1-2 години</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">70%</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">API subscriptions</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Recurring revenue</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2+ години</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">20%</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Донации</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Crowdfunding</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Постоянно</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">10%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">4.5. Метрики за успех</h4>
                    <p>Измерване на въздействието и ефективността на платформата:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Engagement метрики:</strong> Monthly Active Users, времепрекарване, return rate</li>
                        <li><strong>Обществено въздействие:</strong> Медийни цитирания, използване от НПО</li>
                        <li><strong>Данни-driven журналистика:</strong> Брой статии базирани на платформата</li>
                        <li><strong>API adoption:</strong> Брой разработчици използващи API-то</li>
                    </ul>
                </div>
            </section>

            <!-- Section 5: Риск анализ -->
            <section id="section-5" class="mb-20">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">
                    5. Риск анализ и митигационни стратегии
                </h2>
                
                <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Технически рискове</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">5.1. Зависимост от външни източници</h4>
                    <div class="bg-red-50 border-l-4 border-red-400 p-6 my-6">
                        <h5 class="font-semibold text-red-900 mb-2">Риск: Промени в структурата на parliament.bg</h5>
                        <p class="text-red-800 mb-3">Parliament.bg няма стабилен API и редовно променя своята структура, което може да наруши data pipeline-а.</p>
                        <h6 class="font-semibold text-red-900 mb-1">Митигационни мерки:</h6>
                        <ul class="text-red-800 text-sm list-disc list-inside space-y-1">
                            <li>Модулна архитектура на scrapers с лесна адаптация</li>
                            <li>Автоматично detection на промени в структурата</li>
                            <li>Множество backup източници за критични данни</li>
                            <li>Партньорство с parliament.bg за предварително уведомяване</li>
                        </ul>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">5.2. Качество на данните</h4>
                    <div class="bg-orange-50 border-l-4 border-orange-400 p-6 my-6">
                        <h5 class="font-semibold text-orange-900 mb-2">Риск: Неточности в автоматично извлечените данни</h5>
                        <p class="text-orange-800 mb-3">OCR грешки, форматиращи проблеми и човешки грешки в първичните източници.</p>
                        <h6 class="font-semibold text-orange-900 mb-1">Митигационни мерки:</h6>
                        <ul class="text-orange-800 text-sm list-disc list-inside space-y-1">
                            <li>Multi-layer validation на извлечените данни</li>
                            <li>Crowdsourced корекции от потребителите</li>
                            <li>Confidence scores за всяка информация</li>
                            <li>Regular audits от експерти</li>
                        </ul>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Политически и правни рискове</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">5.3. Правни предизвикателства</h4>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 my-6">
                        <h5 class="font-semibold text-yellow-900 mb-2">Риск: Авторски права и достъп до информация</h5>
                        <p class="text-yellow-800 mb-3">Възможни правни спорове относно използването на публично достъпни данни.</p>
                        <h6 class="font-semibold text-yellow-900 mb-1">Митигационни мерки:</h6>
                        <ul class="text-yellow-800 text-sm list-disc list-inside space-y-1">
                            <li>Консултация с правни експерти за compliance</li>
                            <li>Използване само на публично достъпни данни</li>
                            <li>Clear attribution и citing на източниците</li>
                            <li>Активно сътрудничество с държавните институции</li>
                        </ul>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">5.4. Политическо въздействие</h4>
                    <div class="bg-purple-50 border-l-4 border-purple-400 p-6 my-6">
                        <h5 class="font-semibold text-purple-900 mb-2">Риск: Политическо натиск и опити за влияние</h5>
                        <p class="text-purple-800 mb-3">Възможни опити за цензура или политическо влияние върху съдържанието.</p>
                        <h6 class="font-semibold text-purple-900 mb-1">Митигационни мерки:</h6>
                        <ul class="text-purple-800 text-sm list-disc list-inside space-y-1">
                            <li>Прозрачна governance структура</li>
                            <li>Международно hosting и backup</li>
                            <li>Open source код за transparency</li>
                            <li>Broad coalition от поддръжници</li>
                        </ul>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Финансови и операционни рискове</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">5.5. Устойчивост на финансирането</h4>
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-6 my-6">
                        <h5 class="font-semibold text-blue-900 mb-2">Риск: Прекратяване на грантово финансиране</h5>
                        <p class="text-blue-800 mb-3">Зависимостта от грантове в началните етапи създава финансов риск.</p>
                        <h6 class="font-semibold text-blue-900 mb-1">Митигационни мерки:</h6>
                        <ul class="text-blue-800 text-sm list-disc list-inside space-y-1">
                            <li>Диверсифициране на източниците на финансиране</li>
                            <li>Ранно развитие на sustainable revenue streams</li>
                            <li>Изграждане на reserve fund</li>
                            <li>Community-driven support модел</li>
                        </ul>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">5.6. Технически дълг и мащабиране</h4>
                    <div class="bg-gray-50 border-l-4 border-gray-400 p-6 my-6">
                        <h5 class="font-semibold text-gray-900 mb-2">Риск: Неустойчива архитектура при растеж</h5>
                        <p class="text-gray-800 mb-3">Бързото развитие може да доведе до технически дълг и проблеми с производителността.</p>
                        <h6 class="font-semibold text-gray-900 mb-1">Митигационни мерки:</h6>
                        <ul class="text-gray-800 text-sm list-disc list-inside space-y-1">
                            <li>Consistent code reviews и testing</li>
                            <li>Performance monitoring от ранните етапи</li>
                            <li>Modular architecture за лесно refactoring</li>
                            <li>Regular technical debt assessment</li>
                        </ul>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Обобщение на риск матрицата</h3>
                    <p>Общият риск профил на проекта е умерен до нисък, с добре дефинирани митигационни стратегии за всеки идентифициран риск. Ключов фактор за успеха е проактивното управление на рисковете и непрекъснатата адаптация на стратегиите въз основа на променящите се условия.</p>
                </div>
            </section>

            <!-- Section 6: Реализация -->
            <section id="section-6" class="mb-20">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">
                    6. План за реализация
                </h2>
                
                <div class="prose prose-lg max-w-none text-gray-700 space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Времева рамка и ключови етапи</h3>
                    <p>Проектът е структуриран в три основни фази с ясно дефинирани deliverables и timeline:</p>

                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-8 my-8">
                        <h4 class="text-2xl font-semibold text-indigo-900 mb-6">Детайлен timeline</h4>
                        
                        <div class="space-y-8">
                            <div class="border-l-4 border-indigo-400 pl-6">
                                <h5 class="text-lg font-semibold text-indigo-900 mb-2">Месеци 1-2: Research & Setup</h5>
                                <ul class="text-indigo-800 space-y-1 text-sm">
                                    <li>• Детайлен анализ на parliament.bg структурата</li>
                                    <li>• Технически спецификации и архитектура</li>
                                    <li>• Setup на development environment</li>
                                    <li>• Първи прототип на web scraper</li>
                                </ul>
                            </div>
                            
                            <div class="border-l-4 border-blue-400 pl-6">
                                <h5 class="text-lg font-semibold text-blue-900 mb-2">Месеци 3-4: Core Development</h5>
                                <ul class="text-blue-800 space-y-1 text-sm">
                                    <li>• Изграждане на data pipeline</li>
                                    <li>• Основен diff engine</li>
                                    <li>• Database schema и migrations</li>
                                    <li>• Basic web interface</li>
                                </ul>
                            </div>
                            
                            <div class="border-l-4 border-green-400 pl-6">
                                <h5 class="text-lg font-semibold text-green-900 mb-2">Месеци 5-6: MVP Finalization</h5>
                                <ul class="text-green-800 space-y-1 text-sm">
                                    <li>• Testing и bug fixing</li>
                                    <li>• User interface полиране</li>
                                    <li>• Performance optimization</li>
                                    <li>• MVP launch with beta users</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Ресурси и екип</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">6.1. Необходим екип</h4>
                    <p>За успешната реализация на проекта е необходим multidisciplinary екип:</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-8">
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h5 class="font-semibold text-gray-900 mb-3">Технически ядро</h5>
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Lead Developer:</strong> 1.0 FTE</li>
                                <li><strong>Backend Developer:</strong> 0.5 FTE</li>
                                <li><strong>Frontend Developer:</strong> 0.5 FTE</li>
                                <li><strong>DevOps Engineer:</strong> 0.3 FTE</li>
                            </ul>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h5 class="font-semibold text-gray-900 mb-3">Съдържание и продукт</h5>
                            <ul class="text-gray-700 space-y-2 text-sm">
                                <li><strong>Product Manager:</strong> 0.5 FTE</li>
                                <li><strong>UX/UI Designer:</strong> 0.3 FTE</li>
                                <li><strong>Legal Consultant:</strong> 0.1 FTE</li>
                                <li><strong>Domain Expert:</strong> 0.2 FTE</li>
                            </ul>
                        </div>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">6.2. Технологичен стек</h4>
                    <p>Избраните технологии балансират между proven reliability и modern capabilities:</p>

                    <div class="overflow-x-auto my-8">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Компонент</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Технология</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Обосновка</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Backend</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Laravel (PHP)</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">Rapid development, strong ecosystem</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Database</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">PostgreSQL</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">Full-text search, JSON support</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Frontend</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Livewire + Tailwind</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">Server-side rendering, fast development</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Data Pipeline</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Python + Scrapy</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">Robust scraping, NLP libraries</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Deployment</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Docker + Kubernetes</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">Scalability, maintainability</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Бюджет и финансиране</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">6.3. Разходна структура (първа година)</h4>
                    <div class="bg-gray-50 rounded-lg p-6 my-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <h5 class="font-semibold text-gray-900 mb-4">Персонал (70%)</h5>
                                <ul class="text-gray-700 space-y-1 text-sm">
                                    <li>Lead Developer: €45,000</li>
                                    <li>Backend Developer: €22,500</li>
                                    <li>Frontend Developer: €22,500</li>
                                    <li>Product/Design: €20,000</li>
                                    <li><strong>Общо персонал: €110,000</strong></li>
                                </ul>
                            </div>
                            <div>
                                <h5 class="font-semibold text-gray-900 mb-4">Инфраструктура (30%)</h5>
                                <ul class="text-gray-700 space-y-1 text-sm">
                                    <li>Cloud hosting: €12,000</li>
                                    <li>Development tools: €8,000</li>
                                    <li>Legal & compliance: €10,000</li>
                                    <li>Marketing & community: €15,000</li>
                                    <li>Reserve: €2,500</li>
                                    <li><strong>Общо operational: €47,500</strong></li>
                                </ul>
                            </div>
                        </div>
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-lg font-semibold text-gray-900">Общ бюджет първа година: €157,500</p>
                        </div>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">6.4. Стратегия за финансиране</h4>
                    <p>Многоетапен подход към осигуряване на финансиране:</p>
                    <ol class="list-decimal pl-6 space-y-3">
                        <li><strong>Seed funding (€50K):</strong> Частни инвеститори и angel funding за MVP</li>
                        <li><strong>Grant applications:</strong> Horizon Europe, America for Bulgaria Foundation</li>
                        <li><strong>Crowdfunding campaign:</strong> Community-driven подкрепа от гражданското общество</li>
                        <li><strong>Corporate partnerships:</strong> Медийни компании и НПО организации</li>
                    </ol>

                    <h3 class="text-2xl font-semibold text-gray-900 mt-10 mb-4">Следващи стъпки</h3>
                    
                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">6.5. Незабавни действия</h4>
                    <div class="bg-green-50 border-l-4 border-green-400 p-6 my-6">
                        <h5 class="font-semibold text-green-900 mb-3">Приоритетни задачи за следващите 30 дни:</h5>
                        <ol class="text-green-800 space-y-2 text-sm list-decimal list-inside">
                            <li>Подготовка на detailed technical specifications</li>
                            <li>Recruitiране на core team members</li>
                            <li>Подаване на заявления за grants</li>
                            <li>Първи контакти с потенциални partners</li>
                            <li>Setup на legal framework (НПО или стартъп)</li>
                        </ol>
                    </div>

                    <h4 class="text-xl font-semibold text-gray-900 mt-8 mb-3">6.6. Ключови партньорства</h4>
                    <p>Успехът на проекта зависи от изграждането на стратегически партньорства:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong>Академични институции:</strong> СУ, НБУ за изследователска подкрепа</li>
                        <li><strong>Медийни организации:</strong> БНР, БНТ, Dnevnik.bg за дистрибуция</li>
                        <li><strong>НПО сектор:</strong> Transparency International, АОБР за advocacy</li>
                        <li><strong>Технологични компании:</strong> За pro-bono услуги и експертиза</li>
                    </ul>

                    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-8 my-8">
                        <h4 class="text-xl font-semibold text-indigo-900 mb-4">Заключение</h4>
                        <p class="text-indigo-800 leading-relaxed">
                            OpenParliament.bg представлява амбициозен но изпълним проект, който може да трансформира начина, по който българските граждани взаимодействат със законодателния процес. С правилното изпълнение, адекватното финансиране и силните партньорства, платформата има потенциала да стане ключов инструмент за укрепване на демократичните процеси в България.
                        </p>
                        <p class="text-indigo-800 leading-relaxed mt-4">
                            Дългосрочната цел надхвърля самата платформа - тя е да предизвика системна промяна към по-прозрачна и отчетна демокрация, която служи на гражданите, а не на политическите елити.
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="bg-gray-900">
        <div class="mx-auto max-w-7xl px-6 py-24 sm:py-32 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Готови да направим България по-прозрачна?</h2>
                <p class="mx-auto mt-6 max-w-xl text-lg leading-8 text-gray-300">
                    Присъединете се към мисията за изграждане на технологични решения за по-добра демокрация.
                </p>
                <div class="mt-10 flex items-center justify-center gap-x-6">
                    <a href="{{ route('home') }}" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Към началото
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-sm font-semibold leading-6 text-white">
                            Регистрирайте се <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Smooth Scrolling Script -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>