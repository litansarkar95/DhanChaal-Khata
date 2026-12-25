<div class="drawer" id="drawer">
            <a class="d-shade" href="#!" aria-label="মেনু বন্ধ করুন"></a>
            <div class="d-panel">
                <div class="d-head">
                    <a class="navbar-brand" href="<?= base_url(); ?>"
                        ><span class="logo-mk"><i></i><i></i><i></i></span><span><?= $site['name'] ?></span></a
                    ><a class="d-close" href="#!" aria-label="মেনু বন্ধ করুন"><i class="bi bi-x-lg"></i></a>
                </div>
                <div class="d-body">
                    <nav>
                        <div class="d-item">
                            <a class="d-link" href="<?= base_url(); ?>"><i class="bi bi-house"></i><span>হোম</span></a>
                        </div>
                        <details class="d-item" name="dnav">
                            <summary class="d-link">
                                <i class="bi bi-info-circle"></i><span>আমাদের সম্পর্কে</span
                                ><i class="bi bi-chevron-down sign"></i>
                            </summary>
                            <div class="d-sub">
                                <a class="dl" href="<?= base_url(); ?>about"
                                    ><i class="bi bi-stars"></i><span>আমাদের কথা<small>অ্যাবাউট পেজ</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>trainers"
                                    ><i class="bi bi-people"></i><span>প্রশিক্ষক<small>আমাদের টিম</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>faq"
                                    ><i class="bi bi-question-circle"></i
                                    ><span>সাধারণ প্রশ্ন<small>দ্রুত উত্তর</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>gallery"
                                    ><i class="bi bi-images"></i><span>গ্যালারি<small>জিমের পরিবেশ</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>routine"
                                    ><i class="bi bi-calendar-week"></i
                                    ><span>ক্লাস রুটিন<small>কবে কোন ক্লাস</small></span></a
                                ><a class="dl" href="#bmi"
                                    ><i class="bi bi-calculator"></i
                                    ><span>BMI চার্ট<small>নিজের অবস্থা জানুন</small></span></a
                                >
                            </div>
                        </details>
                        <details class="d-item" name="dnav">
                            <summary class="d-link">
                                <i class="bi bi-lightning-charge"></i><span>প্রোগ্রাম</span
                                ><i class="bi bi-chevron-down sign"></i>
                            </summary>
                            <div class="d-sub">
                                <a class="dl" href="#programs"
                                    ><i class="bi bi-lightning-charge"></i
                                    ><span>স্ট্রেংথ ট্রেনিং<small>ওয়েট লিফটিং</small></span></a
                                ><a class="dl" href="#programs"
                                    ><i class="bi bi-heart-pulse"></i
                                    ><span>কার্ডিও<small>ওজন নিয়ন্ত্রণ</small></span></a
                                ><a class="dl" href="#programs"
                                    ><i class="bi bi-flower1"></i><span>ইয়োগা<small>নমনীয়তা</small></span></a
                                ><a class="dl" href="#programs"
                                    ><i class="bi bi-shield"></i><span>বক্সিং<small>আত্মবিশ্বাস</small></span></a
                                ><a class="dl" href="#programs"
                                    ><i class="bi bi-fire"></i><span>ক্রসফিট<small>পুরো শরীর</small></span></a
                                ><a class="dl" href="#programs"
                                    ><i class="bi bi-stopwatch"></i
                                    ><span>পার্সোনাল ট্রেনিং<small>শুধু আপনার জন্য</small></span></a
                                >
                            </div>
                        </details>
                        <div class="d-item">
                            <a class="d-link" href="<?= base_url(); ?>packages"><i class="bi bi-gem"></i><span>প্যাকেজ</span></a>
                        </div>
                        <details class="d-item" name="dnav">
                            <summary class="d-link">
                                <i class="bi bi-speedometer2"></i><span>ড্যাশবোর্ড</span
                                ><i class="bi bi-chevron-down sign"></i>
                            </summary>
                            <div class="d-sub">
                                <a class="dl" href="<?= base_url(); ?>dashboard"
                                    ><i class="bi bi-speedometer2"></i
                                    ><span>মেম্বার ড্যাশবোর্ড<small>নিজের সারসংক্ষেপ</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>workout"
                                    ><i class="bi bi-clipboard2-pulse"></i
                                    ><span>ওয়ার্কআউট প্ল্যান<small>ব্যায়াম ও খাবার</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>profile"
                                    ><i class="bi bi-person-circle"></i
                                    ><span>প্রোফাইল<small>তথ্য দেখুন ও বদলান</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>attendance"
                                    ><i class="bi bi-calendar-check"></i
                                    ><span>অ্যাটেনডেন্স<small>উপস্থিতির হিসাব</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>invoice"
                                    ><i class="bi bi-receipt"></i><span>ইনভয়েস<small>A4 প্রিন্ট</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>payment"
                                    ><i class="bi bi-wallet2"></i><span>পেমেন্ট<small>বিল ও রসিদ</small></span></a
                                ><a class="dl" href="<?= base_url(); ?>settings"
                                    ><i class="bi bi-gear"></i><span>সেটিংস<small>পাসওয়ার্ড বদলান</small></span></a
                                >
                            </div>
                        </details>
                        <div class="d-item">
                            <a class="d-link" href="<?= base_url(); ?>blog"><i class="bi bi-journal-text"></i><span>ব্লগ</span></a>
                        </div>
                        <div class="d-item">
                            <a class="d-link" href="<?= base_url(); ?>contact"
                                ><i class="bi bi-chat-dots"></i><span>যোগাযোগ</span></a
                            >
                        </div>
                    </nav>
                </div>
                <div class="d-foot">
                    <a href="<?= base_url(); ?>join" class="btn btn-main w-100">JOIN NOW <i class="bi bi-arrow-right"></i></a>
                    <a href="<?= base_url(); ?>login" class="btn btn-in w-100">LOG IN <i class="bi bi-box-arrow-in-right"></i></a>
                </div>
            </div>
        </div>