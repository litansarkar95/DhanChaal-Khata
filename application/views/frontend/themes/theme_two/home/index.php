  <?php
$slide = !empty($slides) ? $slides[0] : null;

$bg_url = !empty($slide->image_url)
    ? (preg_match('/^(https?:\/\/|\/)/i', $slide->image_url) ? $slide->image_url : base_url($slide->image_url))
    : 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1920&q=80';

$aria_label = !empty($slide->heading_hl) ? $slide->heading_hl : 'Hero image';
?>

<style>
.hero-bg {
    position: absolute;
    inset: 0;
    z-index: -2;
    background: url('<?= html_escape($bg_url) ?>') center / cover no-repeat;
    animation: zoom 14s var(--ease) both;
}
</style>

<header class="hero" id="home">
    <div class="hero-bg" role="img" aria-label="<?= html_escape($aria_label) ?>"></div>
    <div class="container">
        <div class="copy">
            <?php if (!empty($slide->tag)): ?>
                <p class="kicker"><?= html_escape($slide->tag) ?></p>
            <?php endif; ?>

            <h1>
                <?php if (!empty($slide->heading_before)): ?>
                    <?= html_escape($slide->heading_before) ?><br />
                <?php endif; ?>
                <?php if (!empty($slide->heading_hl)): ?>
                    <em><?= html_escape($slide->heading_hl) ?></em>
                <?php endif; ?>
                <?php if (!empty($slide->heading_after)): ?>
                    <br /><?= html_escape($slide->heading_after) ?>
                <?php endif; ?>
            </h1>

            <?php if (!empty($slide->description)): ?>
                <p class="lead"><?= html_escape($slide->description) ?></p>
            <?php endif; ?>

            <div class="cta">
                <?php if (!empty($slide->button_text)): ?>
                    <a href="<?= html_escape($slide->button_url ?: '#') ?>" class="btn btn-main btn-xl">
                        <?= html_escape($slide->button_text) ?> <i class="bi bi-arrow-right"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($slide->video_text)): ?>
                    <a class="btn btn-play" href="<?= html_escape($slide->video_url ?: '#video') ?>">
                        <span><i class="bi bi-play-fill"></i></span> <?= html_escape($slide->video_text) ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

      <div class="floats">
    <?php foreach ($center_items as $idx => $item): ?>
        <?php $cls = 'fc fc' . ($idx + 1); ?>
        <a class="<?= html_escape($cls) ?>" href="<?= html_escape($item->url ?: '#') ?>">
            <i class="bi <?= html_escape($item->icon ?: 'bi-gem') ?>"></i>
            <span><small><?= html_escape($item->label_small) ?></small><b><?= html_escape($item->label_bold) ?></b></span>
        </a>
    <?php endforeach; ?>
</div>

<div class="herobar">
    <?php foreach ($top_items as $item): ?>
        <div>
            <i class="bi <?= html_escape($item->icon ?: 'bi-calendar2-check') ?>"></i>
            <span>
                <small><?= html_escape($item->label_small) ?></small>
                <b>
                    <?php if (!empty($item->url)): ?>
                        <a href="<?= html_escape($item->url) ?>"><?= html_escape($item->label_bold) ?></a>
                    <?php else: ?>
                        <?= html_escape($item->label_bold) ?>
                    <?php endif; ?>
                </b>
            </span>
        </div>
    <?php endforeach; ?>
</div>
    </div>
</header>

        <main>
            <section class="featwrap" aria-label="আমাদের সুবিধা">
                <div class="container">
                    <div class="row g-3 g-lg-4">
                          <?php 
                          if(isset($bar_items)){
                          foreach ($bar_items as $item){ ?>

                        <div class="col-6 col-lg-3">
                            <article class="feat rv h-100">
                                <span class="ico c0"><i class="bi <?= html_escape($item->icon ?: 'bi-calendar2-check') ?>"></i></span>
                                <h3>  <?= html_escape($item->label_bold) ?></h3>
                                <p><?= html_escape($item->label_small) ?></p>
                            </article>
                        </div>
                        <?php
                          }
                          }
                        ?>
                     
                      
                        
                    </div>
                </div>
            </section>
            <section class="sec" id="about">
                <div class="container">
                    <div class="row align-items-center g-4 g-lg-5">
                        <div class="col-lg-6">
                            <div class="collage rv">
                                <div>
                                    <div
                                        class="ph"
                                        role="img"
                                        aria-label="ট্রেইনারের সামনে ওয়েট তুলছেন একজন"
                                        style="
                                            background-image: url(&quot;https://images.unsplash.com/photo-1758875569256-f37c438cac65?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                                url(&quot;img/pt.webp&quot;);
                                        "
                                    ></div>
                                </div>
                                <div>
                                    <div
                                        class="ph"
                                        role="img"
                                        aria-label="ট্রেইনার ও সদস্য পরিকল্পনা করছেন"
                                        style="
                                            background-image: url(&quot;https://images.unsplash.com/photo-1758875569414-120ebc62ada3?auto=format&fit=crop&w=600&h=460&q=75&quot;),
                                                url(&quot;img/pt.webp&quot;);
                                        "
                                    ></div>
                                </div>
                                <div>
                                    <div
                                        class="ph"
                                        role="img"
                                        aria-label="যন্ত্রপাতিতে ভরা জিম"
                                        style="
                                            background-image: url(&quot;https://images.unsplash.com/photo-1689877020200-403d8542d95d?auto=format&fit=crop&w=600&h=460&q=75&quot;),
                                                url(&quot;img/strength.webp&quot;);
                                        "
                                    ></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <p class="eyebrow">কেন আমরা</p>
                            <h2>আপনার লক্ষ্য, <span class="grad">আমাদের পরিকল্পনা</span></h2>
                            <p class="sub">
                                ফিটনেস মানে শুধু ভারী ওজন তোলা নয়। নিয়মিত অভ্যাস, সঠিক ভঙ্গি, পরিমিত খাবার আর যথেষ্ট
                                বিশ্রাম মিলেই আসে ফল। আমরা প্রতিটি ধাপে আপনার পাশে থাকি।
                            </p>
                            <ol class="steps">
                                <li>
                                    <b>ফ্রি ট্রায়াল</b><span>একদিন এসে জিম ঘুরে দেখুন, ট্রেইনারের সাথে কথা বলুন।</span>
                                </li>
                                <li><b>বডি অ্যাসেসমেন্ট</b><span>ওজন, BMI আর বর্তমান ফিটনেস লেভেল যাচাই।</span></li>
                                <li>
                                    <b>আপনার প্ল্যান শুরু</b
                                    ><span>লক্ষ্য অনুযায়ী ওয়ার্কআউট, আর নিয়মিত অগ্রগতি দেখা।</span>
                                </li>
                            </ol>
                            <a href="join.html" class="btn btn-main btn-xl"
                                >ফ্রি ট্রায়াল নিন <i class="bi bi-arrow-right"></i
                            ></a>
                        </div>
                    </div>
                </div>
            </section>
            <section class="sec white" id="programs">
                <div class="container">
                    <div class="head center">
                        <p class="eyebrow">ট্রেনিং</p>
                        <h2>আমাদের <span class="grad">প্রোগ্রাম</span></h2>
                        <p>আপনার পছন্দের ট্রেনিং বেছে নিন।</p>
                    </div>
                    <div class="filterbox">
                        <input class="pick" type="radio" name="cat" id="c-all" checked /><input
                            class="pick"
                            type="radio"
                            name="cat"
                            id="c-power"
                        /><input class="pick" type="radio" name="cat" id="c-cardio" /><input
                            class="pick"
                            type="radio"
                            name="cat"
                            id="c-mind"
                        />
                        <div class="text-center mb-4">
                            <div class="filters">
                                <label for="c-all">সব</label><label for="c-power">শক্তি</label
                                ><label for="c-cardio">কার্ডিও</label><label for="c-mind">ইয়োগা ও কোচিং</label>
                            </div>
                        </div>
                        <div class="grid-prog" id="progGrid">
                            <article class="prog" data-cat="power">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="স্ট্রেংথ ট্রেনিং"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1605296867304-46d5465a13f1?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                            url(&quot;img/strength.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <span class="tag">সপ্তাহে ৪ দিন</span>
                                    <h3>স্ট্রেংথ ট্রেনিং</h3>
                                    <p>পেশি আর শক্তি বাড়াতে ধাপে ধাপে ওয়েট লিফটিং।</p>
                                    <a href="join.html" class="btn btn-glass"
                                        >ভর্তি হতে চাই <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                            <article class="prog" data-cat="cardio">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="কার্ডিও ও ওজন কমানো"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1638183395699-2c0db5b6afbb?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                            url(&quot;img/cardio.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <span class="tag">সপ্তাহে ৫ দিন</span>
                                    <h3>কার্ডিও ও ওজন কমানো</h3>
                                    <p>দড়ি লাফ, দৌড় আর HIIT দিয়ে ঝরঝরে থাকুন।</p>
                                    <a href="join.html" class="btn btn-glass"
                                        >ভর্তি হতে চাই <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                            <article class="prog" data-cat="mind">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="ইয়োগা ও স্ট্রেচিং"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1747567003821-422438e6fdcc?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                            url(&quot;img/yoga.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <span class="tag">সপ্তাহে ৩ দিন</span>
                                    <h3>ইয়োগা ও স্ট্রেচিং</h3>
                                    <p>নমনীয়তা, ভারসাম্য আর মানসিক প্রশান্তি।</p>
                                    <a href="join.html" class="btn btn-glass"
                                        >ভর্তি হতে চাই <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                            <article class="prog" data-cat="cardio">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="বক্সিং"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                            url(&quot;img/boxing.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <span class="tag">সপ্তাহে ৩ দিন</span>
                                    <h3>বক্সিং</h3>
                                    <p>ব্যাগ ওয়ার্ক ও ফুটওয়ার্কে গতি আর আত্মবিশ্বাস।</p>
                                    <a href="join.html" class="btn btn-glass"
                                        >ভর্তি হতে চাই <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                            <article class="prog" data-cat="power">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="ক্রসফিট"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                            url(&quot;img/crossfit.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <span class="tag">সপ্তাহে ৪ দিন</span>
                                    <h3>ক্রসফিট</h3>
                                    <p>ফাংশনাল মুভমেন্টে পুরো শরীরের ব্যায়াম।</p>
                                    <a href="join.html" class="btn btn-glass"
                                        >ভর্তি হতে চাই <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                            <article class="prog" data-cat="mind">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="পার্সোনাল ট্রেনিং"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=700&h=860&q=75&quot;),
                                            url(&quot;img/pt.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <span class="tag">সময় আপনার পছন্দে</span>
                                    <h3>পার্সোনাল ট্রেনিং</h3>
                                    <p>একজন কোচ শুধু আপনার জন্য, আপনার সময়ে।</p>
                                    <a href="join.html" class="btn btn-glass"
                                        >ভর্তি হতে চাই <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                        </div>
                    </div>
                    <p class="swipe d-md-none"><i class="bi bi-arrow-left-right"></i> পাশে সোয়াইপ করুন</p>
                </div>
            </section>
            <section class="sec" id="split">
                <div class="container">
                    <div class="head center">
                        <p class="eyebrow">ছেলে ও মেয়ে</p>
                        <h2>সবার জন্য <span class="grad">ফিটনেস</span></h2>
                        <p>আপনার লক্ষ্য অনুযায়ী আলাদা প্ল্যান।</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <article class="who rv">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="ছেলেদের ট্রেনিং"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?auto=format&fit=crop&w=900&h=1000&q=75&quot;),
                                            url(&quot;img/strength.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <h3>ছেলেদের ট্রেনিং</h3>
                                    <p>পেশি গঠন, শক্তি বাড়ানো কিংবা ভুঁড়ি কমানো, যেটাই লক্ষ্য হোক।</p>
                                    <ul>
                                        <li><i class="bi bi-check2"></i>মাসল বিল্ডিং প্ল্যান</li>
                                        <li><i class="bi bi-check2"></i>পাওয়ার ও স্ট্রেংথ</li>
                                        <li><i class="bi bi-check2"></i>ফ্যাট লস প্রোগ্রাম</li>
                                    </ul>
                                    <a href="join.html" class="btn btn-glass"
                                        >যোগ দিন <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                        </div>
                        <div class="col-lg-6">
                            <article class="who rv">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="মেয়েদের ট্রেনিং"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1782849206110-4a47f5acb1f0?auto=format&fit=crop&w=900&h=1000&q=75&quot;),
                                            url(&quot;img/yoga.webp&quot;);
                                    "
                                ></div>
                                <div class="body">
                                    <h3>মেয়েদের ট্রেনিং</h3>
                                    <p>টোনড, ফিট আর আত্মবিশ্বাসী থাকতে আলাদা সময়ে স্বাচ্ছন্দ্যের ব্যাচ।</p>
                                    <ul>
                                        <li><i class="bi bi-check2"></i>টোনিং ও স্ট্রেংথ</li>
                                        <li><i class="bi bi-check2"></i>ইয়োগা ও ফ্লেক্সিবিলিটি</li>
                                        <li><i class="bi bi-check2"></i>ওজন নিয়ন্ত্রণ</li>
                                    </ul>
                                    <a href="join.html" class="btn btn-glass"
                                        >যোগ দিন <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
            <section class="sec white" id="team">
                <div class="container">
                    <div class="head center">
                        <p class="eyebrow">আমাদের টিম</p>
                        <h2>আমাদের প্রশিক্ষক</h2>
                        <p>নমুনা নাম ও ছবি, আপনার প্রশিক্ষকদের তথ্য বসান।</p>
                    </div>
                    <div class="row g-3 g-lg-4">
                        <div class="col-6 col-lg-3">
                            <article class="coach h-100">
                                <div
                                    class="tpic"
                                    role="img"
                                    aria-label="স্ট্রেংথ কোচ"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?auto=format&fit=crop&w=600&h=750&q=75&quot;),
                                            url(&quot;img/person.svg&quot;);
                                    "
                                ></div>
                                <div class="in">
                                    <h3>প্রশিক্ষক ১</h3>
                                    <p>স্ট্রেংথ কোচ</p>
                                    <div class="cs">
                                        <a href="https://facebook.com" aria-label="Facebook"
                                            ><i class="bi bi-facebook"></i></a
                                        ><a href="https://instagram.com" aria-label="Instagram"
                                            ><i class="bi bi-instagram"></i></a
                                        ><a href="https://wa.me/8801700000000" aria-label="WhatsApp"
                                            ><i class="bi bi-whatsapp"></i
                                        ></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="col-6 col-lg-3">
                            <article class="coach h-100">
                                <div
                                    class="tpic"
                                    role="img"
                                    aria-label="পার্সোনাল ট্রেইনার"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=600&h=750&q=75&quot;),
                                            url(&quot;img/person.svg&quot;);
                                    "
                                ></div>
                                <div class="in">
                                    <h3>প্রশিক্ষক ২</h3>
                                    <p>পার্সোনাল ট্রেইনার</p>
                                    <div class="cs">
                                        <a href="https://facebook.com" aria-label="Facebook"
                                            ><i class="bi bi-facebook"></i></a
                                        ><a href="https://instagram.com" aria-label="Instagram"
                                            ><i class="bi bi-instagram"></i></a
                                        ><a href="https://wa.me/8801700000000" aria-label="WhatsApp"
                                            ><i class="bi bi-whatsapp"></i
                                        ></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="col-6 col-lg-3">
                            <article class="coach h-100">
                                <div
                                    class="tpic"
                                    role="img"
                                    aria-label="ইয়োগা প্রশিক্ষক"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1611094607507-8c8173e5cf33?auto=format&fit=crop&w=600&h=750&q=75&quot;),
                                            url(&quot;img/person.svg&quot;);
                                    "
                                ></div>
                                <div class="in">
                                    <h3>প্রশিক্ষক ৩</h3>
                                    <p>ইয়োগা প্রশিক্ষক</p>
                                    <div class="cs">
                                        <a href="https://facebook.com" aria-label="Facebook"
                                            ><i class="bi bi-facebook"></i></a
                                        ><a href="https://instagram.com" aria-label="Instagram"
                                            ><i class="bi bi-instagram"></i></a
                                        ><a href="https://wa.me/8801700000000" aria-label="WhatsApp"
                                            ><i class="bi bi-whatsapp"></i
                                        ></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="col-6 col-lg-3">
                            <article class="coach h-100">
                                <div
                                    class="tpic"
                                    role="img"
                                    aria-label="নারী ফিটনেস কোচ"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1782849206110-4a47f5acb1f0?auto=format&fit=crop&w=600&h=750&q=75&quot;),
                                            url(&quot;img/person.svg&quot;);
                                    "
                                ></div>
                                <div class="in">
                                    <h3>প্রশিক্ষক ৪</h3>
                                    <p>নারী ফিটনেস কোচ</p>
                                    <div class="cs">
                                        <a href="https://facebook.com" aria-label="Facebook"
                                            ><i class="bi bi-facebook"></i></a
                                        ><a href="https://instagram.com" aria-label="Instagram"
                                            ><i class="bi bi-instagram"></i></a
                                        ><a href="https://wa.me/8801700000000" aria-label="WhatsApp"
                                            ><i class="bi bi-whatsapp"></i
                                        ></a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <a class="btn btn-line" href="trainers.html">সব প্রশিক্ষক দেখুন</a>
                    </div>
                </div>
            </section>
            <section class="sec dark" id="gallery">
                <div class="container">
                    <div class="head">
                        <div>
                            <p class="eyebrow">গ্যালারি</p>
                            <h2>জিমের <span class="grad">পরিবেশ</span></h2>
                            <p>ছবিতে চাপ দিলে বড় হবে।</p>
                        </div>
                    </div>
                    <div class="gal">
                        <a class="shot" href="#g0"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="কার্ডিও ও ওয়েট জোন"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1771586791190-97ed536c54af?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/cardio.webp&quot;);
                                "
                            ></div>
                            <span>কার্ডিও ও ওয়েট জোন</span></a
                        ><a class="shot" href="#g1"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="বারবেল ট্রেনিং"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1722925541142-5db2668ca492?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/strength.webp&quot;);
                                "
                            ></div>
                            <span>বারবেল ট্রেনিং</span></a
                        ><a class="shot" href="#g2"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="দলগত ইয়োগা"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1728251355604-8df427af7e4f?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/yoga.webp&quot;);
                                "
                            ></div>
                            <span>দলগত ইয়োগা</span></a
                        ><a class="shot" href="#g3"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="গ্রুপ লিফটিং"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1554284126-aa88f22d8b74?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/strength.webp&quot;);
                                "
                            ></div>
                            <span>গ্রুপ লিফটিং</span></a
                        ><a class="shot" href="#g4"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="বক্সিং রিং"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1716307043003-dbe6a5cc496e?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/boxing.webp&quot;);
                                "
                            ></div>
                            <span>বক্সিং রিং</span></a
                        ><a class="shot" href="#g5"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="ব্যাটল রোপ"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1758875569612-94d5e0f1a35f?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/crossfit.webp&quot;);
                                "
                            ></div>
                            <span>ব্যাটল রোপ</span></a
                        ><a class="shot" href="#g6"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="ট্রেডমিল"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1675026482188-8102367ecc16?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/cardio.webp&quot;);
                                "
                            ></div>
                            <span>ট্রেডমিল</span></a
                        ><a class="shot" href="#g7"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="ওয়েট ট্রেনিং"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/strength.webp&quot;);
                                "
                            ></div>
                            <span>ওয়েট ট্রেনিং</span></a
                        ><a class="shot" href="#g8"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="ইয়োগা অনুশীলন"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1611094607507-8c8173e5cf33?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/yoga.webp&quot;);
                                "
                            ></div>
                            <span>ইয়োগা অনুশীলন</span></a
                        ><a class="shot" href="#g9"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="একসাথে ব্যায়াম"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1534258936925-c58bed479fcb?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/pt.webp&quot;);
                                "
                            ></div>
                            <span>একসাথে ব্যায়াম</span></a
                        ><a class="shot" href="#g10"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="কার্ডিও মেশিন"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1765728617805-b9f22d64e5b3?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/cardio.webp&quot;);
                                "
                            ></div>
                            <span>কার্ডিও মেশিন</span></a
                        ><a class="shot" href="#g11"
                            ><div
                                class="ph"
                                role="img"
                                aria-label="ট্রেনিং ফ্লোর"
                                style="
                                    background-image: url(&quot;https://images.unsplash.com/photo-1778828494354-9b717d36dc99?auto=format&fit=crop&w=800&h=1000&q=75&quot;),
                                        url(&quot;img/crossfit.webp&quot;);
                                "
                            ></div>
                            <span>ট্রেনিং ফ্লোর</span></a
                        >
                    </div>
                </div>
            </section>
            <section class="sec" id="packages">
                <div class="container">
                    <div class="head center">
                        <p class="eyebrow">মূল্য তালিকা</p>
                        <h2>মেম্বারশিপ প্যাকেজ</h2>
                        <p>বার্ষিক প্যাকেজে ২ মাস ফ্রি।</p>
                    </div>
                    <div class="billing">
                        <input class="pick" type="radio" name="term" id="t-m" checked /><input
                            class="pick"
                            type="radio"
                            name="term"
                            id="t-y"
                        />
                        <div class="text-center mb-5">
                            <div class="filters"><label for="t-m">মাসিক</label><label for="t-y">বার্ষিক</label></div>
                        </div>
                        <div class="row g-4 justify-content-center">
                            <div class="col-md-6 col-lg-4">
                                <article class="plan rv h-100">
                                    <h3>বেসিক</h3>
                                    <div class="price">
                                        <span class="pm"><b>৳১,৫০০</b><small>/ মাস</small></span
                                        ><span class="py"><b>৳১৫,০০০</b><small>/ বছর</small></span>
                                    </div>
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-check-circle-fill"></i>জিম ফ্লোর ব্যবহার</li>
                                        <li><i class="bi bi-check-circle-fill"></i>কার্ডিও জোন</li>
                                        <li><i class="bi bi-check-circle-fill"></i>লকার সুবিধা</li>
                                        <li class="off"><i class="bi bi-dash-circle"></i>গ্রুপ ক্লাস</li>
                                        <li class="off"><i class="bi bi-dash-circle"></i>ডায়েট প্ল্যান</li>
                                    </ul>
                                    <a href="join.html" class="btn btn-line w-100 mt-auto">এই প্যাকেজ নিন</a>
                                </article>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <article class="plan rv h-100 hot">
                                    <span class="badge-hot">জনপ্রিয়</span>
                                    <h3>স্ট্যান্ডার্ড</h3>
                                    <div class="price">
                                        <span class="pm"><b>৳২,৫০০</b><small>/ মাস</small></span
                                        ><span class="py"><b>৳২৫,০০০</b><small>/ বছর</small></span>
                                    </div>
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-check-circle-fill"></i>বেসিকের সব সুবিধা</li>
                                        <li><i class="bi bi-check-circle-fill"></i>সব গ্রুপ ক্লাস</li>
                                        <li><i class="bi bi-check-circle-fill"></i>মাসিক ডায়েট প্ল্যান</li>
                                        <li class="off"><i class="bi bi-dash-circle"></i>পার্সোনাল ট্রেইনার</li>
                                    </ul>
                                    <a href="join.html" class="btn btn-main w-100 mt-auto">এই প্যাকেজ নিন</a>
                                </article>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <article class="plan rv h-100">
                                    <h3>প্রিমিয়াম</h3>
                                    <div class="price">
                                        <span class="pm"><b>৳৪,৫০০</b><small>/ মাস</small></span
                                        ><span class="py"><b>৳৪৫,০০০</b><small>/ বছর</small></span>
                                    </div>
                                    <ul class="list-unstyled">
                                        <li><i class="bi bi-check-circle-fill"></i>স্ট্যান্ডার্ডের সব সুবিধা</li>
                                        <li><i class="bi bi-check-circle-fill"></i>সপ্তাহে ৩ দিন পার্সোনাল ট্রেইনার</li>
                                        <li><i class="bi bi-check-circle-fill"></i>স্টিম বাথ</li>
                                        <li><i class="bi bi-check-circle-fill"></i>মাসিক বডি অ্যানালাইসিস</li>
                                    </ul>
                                    <a href="join.html" class="btn btn-line w-100 mt-auto">এই প্যাকেজ নিন</a>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="sec white" id="routine">
                <div class="container">
                    <div class="row g-4 g-lg-5">
                        <div class="col-lg-7">
                            <p class="eyebrow">সময়সূচি</p>
                            <h2>ক্লাস <span class="grad">রুটিন</span></h2>
                            <div class="tabs">
                                <input class="pick" type="radio" name="day" id="r0" checked /><input
                                    class="pick"
                                    type="radio"
                                    name="day"
                                    id="r1"
                                /><input class="pick" type="radio" name="day" id="r2" />
                                <div class="filters my-3">
                                    <label for="r0">শনি · সোম · বুধ</label><label for="r1">রবি · মঙ্গল · বৃহঃ</label
                                    ><label for="r2">শুক্রবার</label>
                                </div>
                                <div class="pane p0">
                                    <div class="slot"><time>সকাল ৭টা</time><span>কার্ডিও HIIT</span></div>
                                    <div class="slot"><time>সকাল ১০টা</time><span>নারীদের ব্যাচ</span></div>
                                    <div class="slot"><time>বিকাল ৫টা</time><span>স্ট্রেংথ ট্রেনিং</span></div>
                                    <div class="slot"><time>রাত ৮টা</time><span>বক্সিং</span></div>
                                </div>
                                <div class="pane p1">
                                    <div class="slot"><time>সকাল ৭টা</time><span>ইয়োগা</span></div>
                                    <div class="slot"><time>সকাল ১০টা</time><span>নারীদের ব্যাচ</span></div>
                                    <div class="slot"><time>বিকাল ৫টা</time><span>ক্রসফিট</span></div>
                                    <div class="slot"><time>রাত ৮টা</time><span>বডি বিল্ডিং</span></div>
                                </div>
                                <div class="pane p2">
                                    <div class="slot"><time>বিকাল ৪টা</time><span>ফুল বডি ওয়ার্কআউট</span></div>
                                    <div class="slot"><time>সন্ধ্যা ৭টা</time><span>স্ট্রেচিং ও রিকভারি</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5" id="bmi">
                            <div class="box">
                                <h2>BMI চার্ট</h2>
                                <p class="sub">
                                    BMI = ওজন (কেজি) ÷ উচ্চতা (মিটার)². এটি প্রাপ্তবয়স্কদের জন্য প্রাথমিক ধারণা মাত্র।
                                </p>
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>BMI</th>
                                            <th>অবস্থা</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>১৮.৫ এর কম</td>
                                            <td>ওজন কম</td>
                                        </tr>
                                        <tr>
                                            <td>১৮.৫ – ২৪.৯</td>
                                            <td>স্বাভাবিক</td>
                                        </tr>
                                        <tr>
                                            <td>২৫ – ২৯.৯</td>
                                            <td>ওজন বেশি</td>
                                        </tr>
                                        <tr>
                                            <td>৩০ বা বেশি</td>
                                            <td>স্থূলতা</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="sec" id="voices">
                <div class="container">
                    <div class="head center">
                        <p class="eyebrow">মতামত</p>
                        <h2>প্রশিক্ষক ও সদস্যদের কথা</h2>
                        <p>নমুনা ঘর। অনুমতি নিয়ে আসল মানুষের আসল কথা বসান।</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <figure class="voice h-100">
                                <span class="tag">নমুনা · প্রশিক্ষকের কথা</span><i class="bi bi-quote"></i>
                                <blockquote>
                                    এখানে প্রশিক্ষকের নিজের কথা বসবে: তিনি কীভাবে শেখান আর নতুন সদস্যকে কী পরামর্শ দেন।
                                </blockquote>
                                <figcaption>
                                    <span class="av"><i class="bi bi-person-badge"></i></span
                                    ><span><b>প্রশিক্ষকের নাম</b><small>স্ট্রেংথ কোচ</small></span>
                                </figcaption>
                            </figure>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <figure class="voice h-100">
                                <span class="tag">নমুনা · সদস্যের কথা</span><i class="bi bi-quote"></i>
                                <blockquote>
                                    এখানে একজন সদস্যের আসল মন্তব্য বসবে: কেন ভর্তি হলেন আর এখানে তাঁর কেমন লাগছে।
                                </blockquote>
                                <figcaption>
                                    <span class="av"><i class="bi bi-person"></i></span
                                    ><span><b>সদস্যের নাম</b><small>স্ট্যান্ডার্ড প্যাকেজ</small></span>
                                </figcaption>
                            </figure>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <figure class="voice h-100">
                                <span class="tag">নমুনা · সদস্যের কথা</span><i class="bi bi-quote"></i>
                                <blockquote>
                                    এখানে আরেকজন সদস্যের আসল মন্তব্য বসবে: ক্লাস, পরিবেশ আর প্রশিক্ষক নিয়ে তাঁর
                                    অভিজ্ঞতা।
                                </blockquote>
                                <figcaption>
                                    <span class="av"><i class="bi bi-person"></i></span
                                    ><span><b>সদস্যের নাম</b><small>নারীদের ব্যাচ</small></span>
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                </div>
            </section>
            <section class="sec" id="portal">
                <div class="container">
                    <div class="portal-wide">
                        <div>
                            <p class="eyebrow">মেম্বার পোর্টাল</p>
                            <h2>আপনার ড্যাশবোর্ড</h2>
                            <p>উপস্থিতি, ওয়ার্কআউট প্ল্যান, পেমেন্ট, ইনভয়েস আর প্রোফাইল এক জায়গায়।</p>
                            <a class="btn btn-main" href="dashboard.html"
                                >ড্যাশবোর্ডে যান <i class="bi bi-arrow-right"></i
                            ></a>
                            <a class="btn btn-glass" href="login.html">লগ ইন</a>
                        </div>
                        <ul>
                            <li><i class="bi bi-calendar-check"></i>অ্যাটেনডেন্স</li>
                            <li><i class="bi bi-clipboard2-pulse"></i>ওয়ার্কআউট প্ল্যান</li>
                            <li><i class="bi bi-wallet2"></i>পেমেন্ট</li>
                            <li><i class="bi bi-receipt"></i>A4 ইনভয়েস</li>
                        </ul>
                    </div>
                </div>
            </section>
            <section class="sec" id="blog">
                <div class="container">
                    <div class="head center">
                        <p class="eyebrow">পড়ুন ও জানুন</p>
                        <h2>ফিটনেস ব্লগ</h2>
                        <p>ব্যায়াম, খাবার আর সুস্থ থাকার সহজ পরামর্শ।</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <article class="post h-100">
                                <div class="pic">
                                    <div
                                        class="ph"
                                        role="img"
                                        aria-label="জিমে প্রথম মাস: কোথা থেকে শুরু করবেন"
                                        style="
                                            background-image: url(&quot;https://images.unsplash.com/photo-1758875569399-99a7d80ace43?auto=format&fit=crop&w=800&h=540&q=75&quot;),
                                                url(&quot;img/pt.webp&quot;);
                                        "
                                    ></div>
                                    <span>নতুনদের জন্য</span>
                                </div>
                                <div class="body">
                                    <h3>জিমে প্রথম মাস: কোথা থেকে শুরু করবেন</h3>
                                    <p>
                                        প্রথম মাসের আসল কাজ হলো অভ্যাস তৈরি করা। সপ্তাহে তিন দিন দিয়ে শুরু করুন, মাঝে
                                        বিশ্রাম রাখুন।
                                    </p>
                                    <a class="link" href="blog-details-1.html"
                                        >পুরোটা পড়ুন <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="post h-100">
                                <div class="pic">
                                    <div
                                        class="ph"
                                        role="img"
                                        aria-label="ওয়ার্ম-আপ কেন বাদ দেবেন না"
                                        style="
                                            background-image: url(&quot;https://images.unsplash.com/photo-1611094607507-8c8173e5cf33?auto=format&fit=crop&w=800&h=540&q=75&quot;),
                                                url(&quot;img/yoga.webp&quot;);
                                        "
                                    ></div>
                                    <span>ওয়ার্কআউট</span>
                                </div>
                                <div class="body">
                                    <h3>ওয়ার্ম-আপ কেন বাদ দেবেন না</h3>
                                    <p>ওয়ার্ম-আপ শরীরের তাপমাত্রা বাড়ায় এবং পেশি ও জয়েন্টকে কাজের জন্য তৈরি করে।</p>
                                    <a class="link" href="blog-details-2.html"
                                        >পুরোটা পড়ুন <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="post h-100">
                                <div class="pic">
                                    <div
                                        class="ph"
                                        role="img"
                                        aria-label="ওয়েট তুললেই মেয়েরা কি বডি বিল্ডার হয়ে যায়?"
                                        style="
                                            background-image: url(&quot;https://images.unsplash.com/photo-1722925541142-5db2668ca492?auto=format&fit=crop&w=800&h=540&q=75&quot;),
                                                url(&quot;img/strength.webp&quot;);
                                        "
                                    ></div>
                                    <span>নারী ফিটনেস</span>
                                </div>
                                <div class="body">
                                    <h3>ওয়েট তুললেই মেয়েরা কি বডি বিল্ডার হয়ে যায়?</h3>
                                    <p>না। বড় পেশি গড়তে বছরের পর বছর বিশেষ ধরনের ট্রেনিং ও খাবার লাগে।</p>
                                    <a class="link" href="blog-details-3.html"
                                        >পুরোটা পড়ুন <i class="bi bi-arrow-right"></i
                                    ></a>
                                </div>
                            </article>
                        </div>
                    </div>
                    <div class="text-center mt-4"><a class="btn btn-line" href="blog.html">সব লেখা দেখুন</a></div>
                </div>
            </section>
            <section class="sec white" id="faqs">
                <div class="container">
                    <div class="row g-4 g-lg-5 align-items-center">
                        <div class="col-lg-5">
                            <div class="faq-pic">
                                <div
                                    class="ph"
                                    role="img"
                                    aria-label="ব্যায়ামের প্রস্তুতি"
                                    style="
                                        background-image: url(&quot;https://images.unsplash.com/photo-1550345332-09e3ac987658?auto=format&fit=crop&w=800&h=800&q=75&quot;),
                                            url(&quot;img/boxing.webp&quot;);
                                    "
                                ></div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <p class="eyebrow">সহায়তা</p>
                            <h2>সাধারণ <span class="grad">প্রশ্ন</span></h2>
                            <div class="mt-3">
                                <details class="faq" name="faq" open>
                                    <summary>একদম নতুন, আমি কি পারব?<i class="bi bi-plus-lg"></i></summary>
                                    <p>অবশ্যই। প্রথমে ট্রেইনার আপনার ফিটনেস লেভেল দেখে সহজ প্ল্যান দেবেন।</p>
                                </details>
                                <details class="faq" name="faq">
                                    <summary>মেয়েদের জন্য আলাদা সময় আছে?<i class="bi bi-plus-lg"></i></summary>
                                    <p>আছে। ক্লাস রুটিনে নারীদের ব্যাচের সময় দেওয়া আছে।</p>
                                </details>
                                <details class="faq" name="faq">
                                    <summary>সাথে কী আনতে হবে?<i class="bi bi-plus-lg"></i></summary>
                                    <p>আরামদায়ক পোশাক, পরিষ্কার জুতা, তোয়ালে আর পানির বোতল।</p>
                                </details>
                                <details class="faq" name="faq">
                                    <summary>ফ্রি ট্রায়াল কীভাবে নেব?<i class="bi bi-plus-lg"></i></summary>
                                    <p>নিচের JOIN NOW ফর্ম পূরণ করে হোয়াটসঅ্যাপে পাঠান।</p>
                                </details>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>




           <div class="lb" id="g0" role="dialog" aria-label="কার্ডিও ও ওয়েট জোন">
            <div class="lb-top">
                <span>১ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g11" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="কার্ডিও ও ওয়েট জোন"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1771586791190-97ed536c54af?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/cardio.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g1" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">কার্ডিও ও ওয়েট জোন</p>
        </div>
        <div class="lb" id="g1" role="dialog" aria-label="বারবেল ট্রেনিং">
            <div class="lb-top">
                <span>২ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g0" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="বারবেল ট্রেনিং"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1722925541142-5db2668ca492?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/strength.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g2" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">বারবেল ট্রেনিং</p>
        </div>
        <div class="lb" id="g2" role="dialog" aria-label="দলগত ইয়োগা">
            <div class="lb-top">
                <span>৩ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g1" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="দলগত ইয়োগা"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1728251355604-8df427af7e4f?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/yoga.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g3" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">দলগত ইয়োগা</p>
        </div>
        <div class="lb" id="g3" role="dialog" aria-label="গ্রুপ লিফটিং">
            <div class="lb-top">
                <span>৪ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g2" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="গ্রুপ লিফটিং"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1554284126-aa88f22d8b74?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/strength.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g4" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">গ্রুপ লিফটিং</p>
        </div>
        <div class="lb" id="g4" role="dialog" aria-label="বক্সিং রিং">
            <div class="lb-top">
                <span>৫ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g3" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="বক্সিং রিং"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1716307043003-dbe6a5cc496e?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/boxing.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g5" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">বক্সিং রিং</p>
        </div>
        <div class="lb" id="g5" role="dialog" aria-label="ব্যাটল রোপ">
            <div class="lb-top">
                <span>৬ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g4" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="ব্যাটল রোপ"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1758875569612-94d5e0f1a35f?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/crossfit.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g6" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">ব্যাটল রোপ</p>
        </div>
        <div class="lb" id="g6" role="dialog" aria-label="ট্রেডমিল">
            <div class="lb-top">
                <span>৭ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g5" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="ট্রেডমিল"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1675026482188-8102367ecc16?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/cardio.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g7" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">ট্রেডমিল</p>
        </div>
        <div class="lb" id="g7" role="dialog" aria-label="ওয়েট ট্রেনিং">
            <div class="lb-top">
                <span>৮ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g6" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="ওয়েট ট্রেনিং"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/strength.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g8" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">ওয়েট ট্রেনিং</p>
        </div>
        <div class="lb" id="g8" role="dialog" aria-label="ইয়োগা অনুশীলন">
            <div class="lb-top">
                <span>৯ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g7" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="ইয়োগা অনুশীলন"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1611094607507-8c8173e5cf33?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/yoga.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g9" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">ইয়োগা অনুশীলন</p>
        </div>
        <div class="lb" id="g9" role="dialog" aria-label="একসাথে ব্যায়াম">
            <div class="lb-top">
                <span>১০ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g8" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="একসাথে ব্যায়াম"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1534258936925-c58bed479fcb?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/pt.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g10" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">একসাথে ব্যায়াম</p>
        </div>
        <div class="lb" id="g10" role="dialog" aria-label="কার্ডিও মেশিন">
            <div class="lb-top">
                <span>১১ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g9" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="কার্ডিও মেশিন"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1765728617805-b9f22d64e5b3?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/cardio.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g11" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">কার্ডিও মেশিন</p>
        </div>
        <div class="lb" id="g11" role="dialog" aria-label="ট্রেনিং ফ্লোর">
            <div class="lb-top">
                <span>১২ / ১২</span><a class="lb-btn" href="#!" aria-label="বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
            </div>
            <div class="lb-stage">
                <a class="lb-btn lb-prev" href="#g10" aria-label="আগের ছবি"><i class="bi bi-chevron-left"></i></a>
                <div
                    class="ph big"
                    role="img"
                    aria-label="ট্রেনিং ফ্লোর"
                    style="
                        background-image: url(&quot;https://images.unsplash.com/photo-1778828494354-9b717d36dc99?auto=format&fit=crop&w=1200&h=1500&q=75&quot;),
                            url(&quot;img/crossfit.webp&quot;);
                    "
                ></div>
                <a class="lb-btn lb-next" href="#g0" aria-label="পরের ছবি"><i class="bi bi-chevron-right"></i></a>
            </div>
            <p class="lb-cap">ট্রেনিং ফ্লোর</p>
        </div>
        