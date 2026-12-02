@extends('layouts.app')

@section('title', 'MergeAcademy — Главная')

@section('content')
<div class="main">
    <div id="content" class="grid-container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Hero Section -->
        <div id="box-1" class="glassy-box col-span-12 lg:col-span-8 p-8">
            <h1 class="text-3xl lg:text-4xl font-bold mb-4">Совмести изучение программирования со своим увлечением!</h1>
            <p class="text-lg mb-4"><strong>Добро пожаловать</strong> на наш сайт, где обучение программированию становится увлекательным и доступным!</p>
            <p class="text-lg mb-4">Мы предлагаем курсы, которые помогут вам освоить программирование через <strong>практические задачи</strong> и <strong>творческие проекты</strong>, связанные с определённой тематикой, будь то рисование, дизайн, моделирование или же иностранный язык.</p>
            <p class="text-lg mb-4">Наша цель — сделать обучение интерактивным и интересным, чтобы каждый мог <strong>развивать свои навыки сразу в нескольких направлениях</strong> и в удобном формате!</p>
            <span class="ring block w-full h-px bg-gradient-to-r from-indigo-400 to-purple-400 mt-6 opacity-50"></span>
        </div>

        <!-- Flip Text Section -->
        <div id="box-2" class="col-span-12 lg:col-span-4 flex items-center justify-center">
            <div class="flip-text w-full">
                <div class="flip relative h-64 perspective-1000">
                    <div class="absolute w-full h-full transform-style-3d animate-flip">
                        <div class="absolute w-full h-full backface-hidden bg-indigo-600/20 backdrop-blur-lg rounded-2xl p-4 flex items-center justify-center border border-white/10">
                            <div class="text-center">
                                <div class="text-2xl font-bold">Совмещай</div>
                                <div class="text-2xl font-bold">Развивай</div>
                                <div class="text-2xl font-bold">Расширяй</div>
                            </div>
                        </div>
                        <div class="absolute w-full h-full backface-hidden rotate-y-180 bg-indigo-600/20 backdrop-blur-lg rounded-2xl p-4 flex items-center justify-center border border-white/10">
                            <div class="text-center">
                                <div class="text-2xl font-bold">Направления</div>
                                <div class="text-2xl font-bold">Навыки</div>
                                <div class="text-2xl font-bold">Возможности</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Flexible Schedule -->
        <div class="grid-half glassy-box lg:col-span-6 p-8">
            <h1 class="text-2xl font-bold mb-4">Гибкий график</h1>
            <p class="mb-2">Выстраивай своё расписание, легко совмещай работу и учёбу!</p>
            <p class="mb-4"><strong>Занимайся в свободное время!</strong></p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Изучай теорию</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Выполняй задачи</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Развивай свои навыки</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Погружайся в мир творчества</li>
            </ul>
            <span class="ring block w-full h-px bg-gradient-to-r from-indigo-400 to-purple-400 mt-6 opacity-50"></span>
        </div>
        
        <!-- What awaits you -->
        <div class="grid-half glassy-box lg:col-span-6 p-8">
            <h1 class="text-2xl font-bold mb-4">Тебя ждёт...</h1>
            <p class="mb-2">Участники смогут не только изучить программирование, но и применить его в своих увлечениях!</p>
            <p class="mb-4"><strong>Участников ждут</strong></p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Практические задания</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Интерактивные тесты</li>
                <li class="flex items-center gap-2"><i class="fa-solid fa-check text-indigo-400"></i> Творческие проекты</li>
            </ul>
            <span class="ring block w-full h-px bg-gradient-to-r from-indigo-400 to-purple-400 mt-6 opacity-50"></span>
        </div>
        
        <!-- For whom -->
        <div class="grid-full glassy-box lg:col-span-12 p-8">
            <h1 class="text-2xl font-bold mb-6">Для кого?</h1>
            <div class="grid-list grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="grid-item relative overflow-hidden z-10">
                    <h2 class="text-xl font-bold mb-2 border-b-3 border-amber-400 border-solid inline-block pb-1">Студентов и школьников</h2>
                    <p class="text-lg">тех, кто хочет совместить изучение программирования с другими увлечениями, такими как рисование, музыка или иностранные языки.</                    <div class="corner absolute top-0 right-0 w-4 h-4 bg-amber-400"></div>
                </div>
                <div class="grid-item relative overflow-hidden z-10">
                    <h2 class="text-xl font-bold mb-2 border-b-3 border-amber-400 border-solid inline-block pb-1">Творческих людей</h2>
                    <p class="text-lg">художников или дизайнеров желающих интегрировать программирование в свои проекты, узнать новое и повторить теорию.
                    <div class="corner absolute top-0 right-0 w-4 h-4 bg-amber-400"></div>
                </div>
                <div class="grid-item relative overflow-hidden z-10">
                    <h2 class="text-xl font-bold mb-2 border-b-3 border-amber-400 border-solid inline-block pb-1">Самоучек</h2>
                    <p class="text-lg">людей, желающих самостоятельно изучать программирование в удобном формате, сочетая его с любимыми занятиями.
                    <div class="corner absolute top-0 right-0 w-4 h-4 bg-amber-400"></div>
                </div>
                <div class="grid-item relative overflow-hidden z-10">
                    <h2 class="text-xl font-bold mb-2 border-b-3 border-amber-400 border-solid inline-block pb-1">Профессионалов</h2>
                    <p class="text-lg">специалистов, стремящихся развивать свои навыки в программировании и применять их в своей профессиональной деятельности, а также желающих расширить свой кругозор.
                    <div class="corner absolute top-0 right-0 w-4 h-4 bg-amber-400"></div>
                </div>
            </div>
        </div>
        
        <!-- Testimonials -->
        <div class="grid-full lg:col-span-12">
            <h1 class="rounded-header text-2xl font-bold mb-6 px-4">Отзывы</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="quote-box bg-gradient-to-br from-white/20 to-white/5 border-l-4 border-amber-400 p-6 rounded-r-xl">
                    <p class="mb-4 text-lg font-medium leading-relaxed italic text-white">«Merge Academy перевернул мое представление об обучении! Теперь я создаю интерактивные арт-проекты, которые впечатляют клиентов»</p>
                    <div class="quote-author flex items-center gap-3">
                        <div class="author-info">
                            <span class="author-name font-semibold">Алина, 24 года</span>
                            <span class="author-title text-sm text-slate-300">Дизайнер</span>
                        </div>
                    </div>
                </div>
                <div class="quote-box bg-gradient-to-br from-white/20 to-white/5 border-l-4 border-amber-400 p-6 rounded-r-xl">
                    <p class="mb-4 text-lg font-medium leading-relaxed italic text-white">«Как frontend-разработчик с 5-летним опытом пришел за новыми подходами - не ошибся. Курс по генеративному дизайну открыл неожиданные способы применения JS. Особенно ценю кейсы из реальных креативных проектов»</p>
                    <div class="quote-author flex items-center gap-3">
                        <div class="author-info">
                            <span class="author-name font-semibold">Дмитрий, 28 лет</span>
                            <span class="author-title text-sm text-slate-300">Frontend-разработчик</span>
                        </div>
                    </div>
                </div>
                <div class="quote-box bg-gradient-to-br from-white/20 to-white/5 border-l-4 border-amber-400 p-6 rounded-r-xl">
                    <p class="mb-4 text-lg font-medium leading-relaxed italic text-white">«Это же магия какая-то! Я художник и всегда боялась кода, но здесь через рисование освоила базовый JavaScript. Теперь мои интерактивные арт-проекты нравятся заказчикам в 3 раза чаще!»</p>
                    <div class="quote-author flex items-center gap-3">
                        <div class="author-info">
                            <span class="author-name font-semibold">Алина, 25 лет</span>
                            <span class="author-title text-sm text-slate-300">Художник цифрового искусства</span>
                        </div>
                    </div>
                </div>
                <div class="quote-box bg-gradient-to-br from-white/20 to-white/5 border-l-4 border-amber-400 p-6 rounded-r-xl">
                    <p class="mb-4 text-lg font-medium leading-relaxed italic text-white">«Это же магия какая-то! Я художник и всегда боялась кода, но здесь через рисование освоила базовый JavaScript. Теперь мои интерактивные арт-проекты нравятся заказчикам в 3 раза чаще!»</p>
                    <div class="quote-author flex items-center gap-3">
                        <div class="author-info">
                            <span class="author-name font-semibold">Алина, 25 лет</span>
                            <span class="author-title text-sm text-slate-300">Художник цифрового искусства</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CTA Section -->
        <div class="grid-half agit-container lg:col-span-6 bg-gradient-to-br from-indigo-600/30 to-purple-600/30 border border-indigo-500/30 rounded-2xl p-8 backdrop-blur-lg">
            <div class="agit-header text-center mb-8">
                <h2 class="text-3xl font-bold mb-2">Готов начать?</h2>
                <p class="text-lg text-slate-300">Зарегистрируйся сейчас и получи доступ к нашим курсам!</p>
            </div>
            <ul class="agit-features space-y-4 mb-8">
                <li class="feature-item flex items-start gap-3">
                    <i class="fa-solid fa-check text-emerald-400 text-xl mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="block text-lg">Обучение через творчество</strong>
                        <span class="text-slate-300">— Погружайся в программирование, создавая крутые проекты: цифровой арт, электронную музыку, дизайн сайтов и собственные игры.</span>
                    </div>
                </li>
                <li class="feature-item flex items-start gap-3">
                    <i class="fa-solid fa-check text-emerald-400 text-xl mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="block text-lg">Индивидуальный подход</strong>
                        <span class="text-slate-300">— Не просто учись кодить - осваивай то, что тебе интересно! Визуальные эффекты, веб-дизайн, геймдев - выбирай своё направление.</span>
                    </div>
                </li>
                <li class="feature-item flex items-start gap-3">
                    <i class="fa-solid fa-check text-emerald-400 text-xl mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="block text-lg">Развитие креативности + hard skills</strong>
                        <span class="text-slate-300">— Прокачиваешь не только код, но и гибкое мышление, умение решать нестандартные задачи и воплощать идеи в жизнь.</span>
                    </div>
                </li>
                <li class="feature-item flex items-start gap-3">
                    <i class="fa-solid fa-check text-emerald-400 text-xl mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="block text-lg">Реальные проекты</strong>
                        <span class="text-slate-300">— Не просто теория - уже во время обучения ты разработаешь свой проект, который сможешь показать работодателям или заказчикам.</span>
                    </div>
                </li>
                <li class="feature-item flex items-start gap-3">
                    <i class="fa-solid fa-check text-emerald-400 text-xl mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="block text-lg">Комьюнити единомышленников</strong>
                        <span class="text-slate-300">— Обсуждай идеи, получай обратную связь и вдохновляйся вместе с такими же увлечёнными людьми.</span>
                    </div>
                </li>
                <li class="feature-item flex items-start gap-3">
                    <i class="fa-solid fa-check text-emerald-400 text-xl mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="block text-lg">Гибкий график под твой ритм</strong>
                        <span class="text-slate-300">— Можно учиться в удобное время - без стресса, в комфортном темпе, даже если у тебя учёба или работа.</span>
                    </div>
                </li>
            </ul>
            <a href="{{ route('authorization') }}" class="btn btn-primary btn-full w-full py-4 text-lg" title="Вход/Регистрация">
                <i class="fa-solid fa-right-to-bracket mr-2"></i> Вход / Регистрация
            </a>
        </div>
        
        <!-- Newsletter Subscription -->
        <div class="grid-half subscription-container lg:col-span-6 bg-gradient-to-br from-purple-600/30 to-indigo-600/30 border border-purple-500/30 rounded-2xl p-8 backdrop-blur-lg">
            <div class="subscription-header text-center mb-8">
                <h2 class="text-2xl font-bold mb-2">Подпишитесь на наши новости!</h2>
                <p class="text-slate-300">Будьте в курсе последних обновлений и акций</p>
            </div>
            <form class="subscription-form" id="subscriptionForm" action="#" method="POST">
                @csrf
                <div class="space-y-4">
                    <div class="form-group">
                        <label for="name" class="block text-sm font-medium text-white mb-1">Имя <span title="Обязательное поле" class="required-field text-amber-400">*</span></label>
                        <input type="text" id="name" name="name" placeholder="Ваше имя" required class="form-input w-full">
                    </div>
                    <div class="form-group">
                        <label for="surname" class="block text-sm font-medium text-white mb-1">Фамилия</label>
                        <input type="text" id="surname" name="surname" placeholder="Ваша фамилия" class="form-input w-full">
                    </div>
                    <div class="form-group">
                        <label for="email" class="block text-sm font-medium text-white mb-1">Email <span title="Обязательное поле" class="required-field text-amber-400">*</span></label>
                        <input type="email" id="email" name="email" placeholder="example@mail.com" required class="form-input w-full">
                    </div>
                    <div class="checkbox-group flex items-start gap-3">
                        <input type="checkbox" id="agree" name="agree" required class="mt-1 w-4 h-4 text-indigo-600 border-slate-600 rounded focus:ring-indigo-500">
                        <label for="agree" class="text-slate-300 mt-1">Я согласен получать информационные и рекламные сообщения <span title="Обязательное поле" class="required-field text-amber-400">*</span></label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full w-full py-3 mt-4" title="Подписка">Подписаться</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Flip animation for box-2
        const flipElement = document.query('.flip-text .flip');
        if (flipElement) {
            let flipped = false;
            setInterval(() => {
                flipped = !flipped;
                flipElement.style.transform = flipped ? 'rotateY(180deg)' : 'rotateY(0deg)';
            }, 3000);
        }
        
        // Subscription form
        const subscriptionForm = document.getElementById('subscriptionForm');
        if (subscriptionForm) {
            subscriptionForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                try {
                    const response = await fetch('#', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        alert('Спасибо за подписку!');
                        this.reset();
                    } else {
                        alert(data.message || 'Ошибка при подписке');
                    }
                } catch (error) {
                    console.error('Subscription error:', error);
                    alert('Ошибка при подписке');
                }
            });
        }
    </script>
@endsection