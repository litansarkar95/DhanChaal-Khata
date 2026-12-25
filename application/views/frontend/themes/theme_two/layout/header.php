  <nav class="navbar navbar-expand-xl sticky-top mainnav">
            <div class="container">
                <div class="navshell">
                    <a class="navbar-brand" href="<?= base_url(); ?>"
                        ><span class="logo-mk"><i></i><i></i><i></i></span><span><?= $site['name'] ?></span></a
                    >
                    <ul class="navbar-nav deskmenu" id="menu">
                        <li class="nav-item"><a class="nav-link" href="<?= base_url(); ?>">হোম</a></li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" aria-haspopup="true">
                                আমাদের সম্পর্কে
                            </button>
                            <div class="dropdown-menu mega md">
                                <div class="mega-in">
                                    <div class="mega-col">
                                        <a class="mi" href="<?= base_url(); ?>about"
                                            ><span class="mi-ico"><i class="bi bi-stars"></i></span
                                            ><span><b>কেন আমরা</b><small>আমাদের কাজের ধরন</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>trainers"
                                            ><span class="mi-ico"><i class="bi bi-people"></i></span
                                            ><span><b>প্রশিক্ষক</b><small>আমাদের টিম</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>gallery"
                                            ><span class="mi-ico"><i class="bi bi-images"></i></span
                                            ><span><b>গ্যালারি</b><small>জিমের পরিবেশ</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>routine"
                                            ><span class="mi-ico"><i class="bi bi-calendar-week"></i></span
                                            ><span><b>ক্লাস রুটিন</b><small>কবে কোন ক্লাস</small></span></a
                                        ><a class="mi" href="#bmi"
                                            ><span class="mi-ico"><i class="bi bi-calculator"></i></span
                                            ><span><b>BMI ক্যালকুলেটর</b><small>নিজের অবস্থা জানুন</small></span></a
                                        >
                                    </div>
                                    <a class="mega-card" href="<?= base_url(); ?>join"
                                        ><div
                                            class="ph"
                                            role="img"
                                            aria-label="ফ্রি ট্রায়াল"
                                            style="
                                                background-image: url(&quot;https://images.unsplash.com/photo-1758875569414-120ebc62ada3?auto=format&fit=crop&w=520&h=600&q=75&quot;),
                                                    url(&quot;img/pt.webp&quot;);
                                            "
                                        ></div>
                                        <span
                                            ><b>ফ্রি ট্রায়াল</b
                                            ><small>একদিন ঘুরে দেখুন <i class="bi bi-arrow-right"></i></small></span
                                    ></a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" aria-haspopup="true">
                                প্রোগ্রাম
                            </button>
                            <div class="dropdown-menu mega xl">
                                <div class="mega-in">
                                    <div class="mega-col">
                                        <h6>শক্তি ও পেশি</h6>
                                        <a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-lightning-charge"></i></span
                                            ><span><b>ওয়েট লিফটিং</b><small>বেসিক থেকে অ্যাডভান্স</small></span></a
                                        ><a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-trophy"></i></span
                                            ><span><b>বডি বিল্ডিং</b><small>পেশি গঠনের প্ল্যান</small></span></a
                                        ><a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-fire"></i></span
                                            ><span><b>ক্রসফিট</b><small>পুরো শরীরের ব্যায়াম</small></span></a
                                        >
                                    </div>
                                    <div class="mega-col">
                                        <h6>কার্ডিও ও কমব্যাট</h6>
                                        <a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-heart-pulse"></i></span
                                            ><span><b>ওজন কমানো</b><small>HIIT ও কার্ডিও</small></span></a
                                        ><a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-shield"></i></span
                                            ><span><b>বক্সিং</b><small>গতি ও আত্মবিশ্বাস</small></span></a
                                        ><a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-bicycle"></i></span
                                            ><span><b>স্ট্যামিনা</b><small>দম বাড়ানোর ক্লাস</small></span></a
                                        >
                                    </div>
                                    <div class="mega-col">
                                        <h6>মন ও কোচিং</h6>
                                        <a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-flower1"></i></span
                                            ><span><b>ইয়োগা</b><small>নমনীয়তা ও প্রশান্তি</small></span></a
                                        ><a class="mi" href="#split"
                                            ><span class="mi-ico"><i class="bi bi-person-arms-up"></i></span
                                            ><span><b>নারীদের ব্যাচ</b><small>আলাদা সময়ে</small></span></a
                                        ><a class="mi" href="#programs"
                                            ><span class="mi-ico"><i class="bi bi-stopwatch"></i></span
                                            ><span><b>পার্সোনাল ট্রেনিং</b><small>শুধু আপনার জন্য</small></span></a
                                        >
                                    </div>
                                    <a class="mega-card" href="<?= base_url(); ?>join"
                                        ><div
                                            class="ph"
                                            role="img"
                                            aria-label="নতুন ব্যাচ"
                                            style="
                                                background-image: url(&quot;https://images.unsplash.com/photo-1599058917212-d750089bc07e?auto=format&fit=crop&w=520&h=600&q=75&quot;),
                                                    url(&quot;img/crossfit.webp&quot;);
                                            "
                                        ></div>
                                        <span
                                            ><b>নতুন ব্যাচ</b
                                            ><small>আসন বুক করুন <i class="bi bi-arrow-right"></i></small></span
                                    ></a>
                                </div>
                                <div class="mega-foot">
                                    <span><i class="bi bi-gift"></i> প্রথম দিন ফ্রি ট্রায়াল</span
                                    ><a href="<?= base_url(); ?>join">এখনই বুক করুন <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" aria-haspopup="true">প্যাকেজ</button>
                            <div class="dropdown-menu mega sm">
                                <div class="mega-in">
                                    <div class="mega-col">
                                        <a class="mi" href="<?= base_url(); ?>packages"
                                            ><span class="mi-ico"><i class="bi bi-circle"></i></span
                                            ><span><b>বেসিক</b><small>৳১,৫০০ / মাস</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>packages"
                                            ><span class="mi-ico"><i class="bi bi-star-half"></i></span
                                            ><span><b>স্ট্যান্ডার্ড</b><small>৳২,৫০০ / মাস</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>packages"
                                            ><span class="mi-ico"><i class="bi bi-gem"></i></span
                                            ><span><b>প্রিমিয়াম</b><small>৳৪,৫০০ / মাস</small></span></a
                                        >
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" aria-haspopup="true">
                                ড্যাশবোর্ড
                            </button>
                            <div class="dropdown-menu mega md">
                                <div class="mega-in">
                                    <div class="mega-col">
                                        <a class="mi" href="<?= base_url(); ?>dashboard"
                                            ><span class="mi-ico"><i class="bi bi-speedometer2"></i></span
                                            ><span><b>মেম্বার ড্যাশবোর্ড</b><small>নিজের সারসংক্ষেপ</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>workout"
                                            ><span class="mi-ico"><i class="bi bi-clipboard2-pulse"></i></span
                                            ><span><b>ওয়ার্কআউট প্ল্যান</b><small>ব্যায়াম ও খাবার</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>profile"
                                            ><span class="mi-ico"><i class="bi bi-person-circle"></i></span
                                            ><span><b>প্রোফাইল</b><small>তথ্য দেখুন ও বদলান</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>attendance"
                                            ><span class="mi-ico"><i class="bi bi-calendar-check"></i></span
                                            ><span><b>অ্যাটেনডেন্স</b><small>উপস্থিতির হিসাব</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>invoice"
                                            ><span class="mi-ico"><i class="bi bi-receipt"></i></span
                                            ><span><b>ইনভয়েস</b><small>A4 প্রিন্ট</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>payment"
                                            ><span class="mi-ico"><i class="bi bi-wallet2"></i></span
                                            ><span><b>পেমেন্ট</b><small>বিল ও রসিদ</small></span></a
                                        ><a class="mi" href="<?= base_url(); ?>settings"
                                            ><span class="mi-ico"><i class="bi bi-gear"></i></span
                                            ><span><b>সেটিংস</b><small>পাসওয়ার্ড বদলান</small></span></a
                                        >
                                    </div>
                                    <a class="mega-card" href="<?= base_url(); ?>login"
                                        ><div
                                            class="ph"
                                            role="img"
                                            aria-label="লগ ইন"
                                            style="
                                                background-image: url(&quot;https://images.unsplash.com/photo-1758875569414-120ebc62ada3?auto=format&fit=crop&w=520&h=600&q=75&quot;),
                                                    url(&quot;img/pt.webp&quot;);
                                            "
                                        ></div>
                                        <span
                                            ><b>লগ ইন</b
                                            ><small>নিজের একাউন্টে যান <i class="bi bi-arrow-right"></i></small></span
                                    ></a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url(); ?>blog">ব্লগ</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url(); ?>contact">যোগাযোগ</a></li>
                    </ul>
                    <a href="<?= base_url(); ?>join" class="btn btn-main join-top">JOIN NOW <i class="bi bi-arrow-up-right"></i></a>
                    <a class="burger" href="#drawer" aria-label="মেনু খুলুন"><span></span><span></span><span></span></a>
                </div>
            </div>
        </nav>