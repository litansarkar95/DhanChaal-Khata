
     

     
        <header
            class="pagehead"
            style="
                background-image: linear-gradient(90deg, #0e100ff2 0%, #0e100fc7 45%, #0e100f59 100%),
                    url(&quot;https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?auto=format&fit=crop&w=1920&q=75&quot;),
                    url(&quot;img/crossfit.webp&quot;);
            "
        >
            <div class="container">
                <h1>ভর্তি ফর্ম</h1>
                <p>তারকা (*) দেওয়া ঘরগুলো অবশ্যই পূরণ করুন</p>
                <nav><a href="index.html">হোম</a> <i class="bi bi-chevron-right"></i> <span>ভর্তি ফর্ম</span></nav>
            </div>
        </header>
        <main>
            <section class="sec">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <form class="joinform" action="success.html" method="post" enctype="multipart/form-data">
                                <!-- ডাইনামিক করার সময়: action="join.php" -->
                                <fieldset class="fstep">
                                    <legend>
                                        <span>১</span>
                                        <div><b>ব্যক্তিগত তথ্য</b><small>আপনার পরিচয় ও যোগাযোগ</small></div>
                                    </legend>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label" for="name">পুরো নাম <em>*</em></label
                                            ><input
                                                class="form-control"
                                                id="name"
                                                name="name"
                                                type="text"
                                                required
                                                autocomplete="name"
                                            />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="father">বাবা / অভিভাবকের নাম</label
                                            ><input class="form-control" id="father" name="father" type="text" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="mother">মায়ের নাম</label
                                            ><input class="form-control" id="mother" name="mother" type="text" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="dob">জন্ম তারিখ <em>*</em></label
                                            ><input class="form-control" id="dob" name="dob" type="date" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="gender">লিঙ্গ <em>*</em></label
                                            ><select class="form-select" id="gender" name="gender" required>
                                                <option value="">বেছে নিন</option>
                                                <option>পুরুষ</option>
                                                <option>নারী</option>
                                                <option>অন্যান্য</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="phone">মোবাইল নাম্বার <em>*</em></label
                                            ><input
                                                class="form-control"
                                                id="phone"
                                                name="phone"
                                                type="tel"
                                                required
                                                pattern="01[3-9][0-9]{8}"
                                                placeholder="01XXXXXXXXX"
                                                title="১১ সংখ্যার মোবাইল নাম্বার"
                                            />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="email">ইমেইল</label
                                            ><input class="form-control" id="email" name="email" type="email" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="job">পেশা</label
                                            ><input class="form-control" id="job" name="job" type="text" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="blood">রক্তের গ্রুপ</label
                                            ><select class="form-select" id="blood" name="blood">
                                                <option value="">বেছে নিন</option>
                                                <option>A+</option>
                                                <option>A−</option>
                                                <option>B+</option>
                                                <option>B−</option>
                                                <option>AB+</option>
                                                <option>AB−</option>
                                                <option>O+</option>
                                                <option>O−</option>
                                                <option>জানি না</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="address">বর্তমান ঠিকানা</label
                                            ><textarea
                                                class="form-control"
                                                id="address"
                                                name="address"
                                                rows="2"
                                            ></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="photo">পাসপোর্ট সাইজ ছবি</label
                                            ><input
                                                class="form-control"
                                                id="photo"
                                                name="photo"
                                                type="file"
                                                accept="image/*"
                                            />
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="fstep">
                                    <legend>
                                        <span>২</span>
                                        <div><b>জরুরি যোগাযোগ</b><small>কোনো সমস্যা হলে যাঁকে ফোন করা হবে</small></div>
                                    </legend>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label" for="ename">নাম <em>*</em></label
                                            ><input class="form-control" id="ename" name="ename" type="text" required />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="erel">সম্পর্ক <em>*</em></label
                                            ><input class="form-control" id="erel" name="erel" type="text" required />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="ephone">মোবাইল <em>*</em></label
                                            ><input
                                                class="form-control"
                                                id="ephone"
                                                name="ephone"
                                                type="tel"
                                                required
                                                pattern="01[3-9][0-9]{8}"
                                                placeholder="01XXXXXXXXX"
                                                title="১১ সংখ্যার মোবাইল নাম্বার"
                                            />
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="fstep">
                                    <legend>
                                        <span>৩</span>
                                        <div><b>শরীর ও স্বাস্থ্য</b><small>নিরাপদ প্ল্যান তৈরির জন্য</small></div>
                                    </legend>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label" for="height">উচ্চতা (সেমি)</label
                                            ><input
                                                class="form-control"
                                                id="height"
                                                name="height"
                                                type="number"
                                                min="100"
                                                max="230"
                                            />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="weight">ওজন (কেজি)</label
                                            ><input
                                                class="form-control"
                                                id="weight"
                                                name="weight"
                                                type="number"
                                                min="25"
                                                max="250"
                                            />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="exp">ব্যায়ামের অভিজ্ঞতা</label
                                            ><select class="form-select" id="exp" name="exp">
                                                <option value="">বেছে নিন</option>
                                                <option>একদম নতুন</option>
                                                <option>১ বছরের কম</option>
                                                <option>১ বছরের বেশি</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <p class="form-label mb-0">কোনো সমস্যা থাকলে টিক দিন</p>
                                        </div>
                                        <div class="col-12">
                                            <div class="chips">
                                                <label
                                                    ><input type="checkbox" name="health[]" value="হৃদরোগ" /><span
                                                        >হৃদরোগ</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="health[]" value="উচ্চ রক্তচাপ" /><span
                                                        >উচ্চ রক্তচাপ</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="health[]" value="ডায়াবেটিস" /><span
                                                        >ডায়াবেটিস</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="health[]" value="হাঁপানি" /><span
                                                        >হাঁপানি</span
                                                    ></label
                                                ><label
                                                    ><input
                                                        type="checkbox"
                                                        name="health[]"
                                                        value="কোমর বা হাঁটুর ব্যথা"
                                                    /><span>কোমর বা হাঁটুর ব্যথা</span></label
                                                ><label
                                                    ><input
                                                        type="checkbox"
                                                        name="health[]"
                                                        value="সাম্প্রতিক অপারেশন"
                                                    /><span>সাম্প্রতিক অপারেশন</span></label
                                                ><label
                                                    ><input type="checkbox" name="health[]" value="গর্ভাবস্থা" /><span
                                                        >গর্ভাবস্থা</span
                                                    ></label
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="health_note"
                                                >অন্য কোনো অসুখ, আঘাত বা নিয়মিত ওষুধ</label
                                            ><textarea
                                                class="form-control"
                                                id="health_note"
                                                name="health_note"
                                                rows="2"
                                            ></textarea>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="fstep">
                                    <legend>
                                        <span>৪</span>
                                        <div><b>আপনার লক্ষ্য</b><small>একাধিক বেছে নিতে পারেন</small></div>
                                    </legend>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="chips">
                                                <label
                                                    ><input type="checkbox" name="goal[]" value="ওজন কমানো" /><span
                                                        >ওজন কমানো</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="goal[]" value="ওজন বাড়ানো" /><span
                                                        >ওজন বাড়ানো</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="goal[]" value="পেশি গঠন" /><span
                                                        >পেশি গঠন</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="goal[]" value="ফিট থাকা" /><span
                                                        >ফিট থাকা</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="goal[]" value="শক্তি বাড়ানো" /><span
                                                        >শক্তি বাড়ানো</span
                                                    ></label
                                                ><label
                                                    ><input type="checkbox" name="goal[]" value="নমনীয়তা" /><span
                                                        >নমনীয়তা</span
                                                    ></label
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset class="fstep">
                                    <legend>
                                        <span>৫</span>
                                        <div><b>মেম্বারশিপ</b><small>প্যাকেজ, সময় ও পেমেন্ট</small></div>
                                    </legend>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <p class="form-label">প্যাকেজ <em>*</em></p>
                                            <div class="methods three">
                                                <label class="method"
                                                    ><input type="radio" name="package" value="বেসিক" /><span
                                                        ><b>বেসিক</b><small>৳১,৫০০ / মাস</small></span
                                                    ></label
                                                ><label class="method"
                                                    ><input
                                                        type="radio"
                                                        name="package"
                                                        value="স্ট্যান্ডার্ড"
                                                        checked
                                                    /><span
                                                        ><b>স্ট্যান্ডার্ড</b><small>৳২,৫০০ / মাস</small></span
                                                    ></label
                                                ><label class="method"
                                                    ><input type="radio" name="package" value="প্রিমিয়াম" /><span
                                                        ><b>প্রিমিয়াম</b><small>৳৪,৫০০ / মাস</small></span
                                                    ></label
                                                >
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="duration">মেয়াদ <em>*</em></label
                                            ><select class="form-select" id="duration" name="duration" required>
                                                <option value="">বেছে নিন</option>
                                                <option>১ মাস</option>
                                                <option>৩ মাস</option>
                                                <option>৬ মাস</option>
                                                <option>১ বছর</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="start">শুরুর তারিখ <em>*</em></label
                                            ><input class="form-control" id="start" name="start" type="date" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="batch">পছন্দের সময়</label
                                            ><select class="form-select" id="batch" name="batch">
                                                <option value="">বেছে নিন</option>
                                                <option>সকাল ৭টা</option>
                                                <option>সকাল ১০টা</option>
                                                <option>বিকাল ৫টা</option>
                                                <option>রাত ৮টা</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="coach">পার্সোনাল ট্রেইনার লাগবে?</label
                                            ><select class="form-select" id="coach" name="coach">
                                                <option value="">বেছে নিন</option>
                                                <option>না</option>
                                                <option>হ্যাঁ</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="pay">পেমেন্টের মাধ্যম</label
                                            ><select class="form-select" id="pay" name="pay">
                                                <option value="">বেছে নিন</option>
                                                <option>বিকাশ</option>
                                                <option>নগদ</option>
                                                <option>কার্ড</option>
                                                <option>নগদ টাকা</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="source">আমাদের কথা কোথায় জানলেন?</label
                                            ><select class="form-select" id="source" name="source">
                                                <option value="">বেছে নিন</option>
                                                <option>বন্ধু বা পরিবার</option>
                                                <option>ফেসবুক</option>
                                                <option>ইউটিউব</option>
                                                <option>রাস্তার সাইনবোর্ড</option>
                                                <option>অন্য</option>
                                            </select>
                                        </div>
                                    </div>
                                </fieldset>
                                <div class="fstep">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="agree"
                                            name="agree"
                                            required
                                        /><label class="form-check-label" for="agree"
                                            >আমি <a href="terms.html">শর্তাবলি</a> ও
                                            <a href="privacy.html">গোপনীয়তা নীতি</a> পড়েছি এবং মেনে নিচ্ছি। দেওয়া
                                            তথ্য সঠিক। <em>*</em></label
                                        >
                                    </div>
                                    <div class="form-check mt-2">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="guard"
                                            name="guardian"
                                        /><label class="form-check-label" for="guard"
                                            >বয়স ১৮ এর কম হলে: আমার অভিভাবকের অনুমতি আছে।</label
                                        >
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 mt-4">
                                        <button class="btn btn-main btn-xl">
                                            আবেদন জমা দিন <i class="bi bi-arrow-right"></i></button
                                        ><button type="reset" class="btn btn-line">ফর্ম খালি করুন</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-4">
                            <aside class="bside">
                                <div class="box">
                                    <h3>ভর্তি ফি ও খরচ</h3>
                                    <ul class="kv">
                                        <li><span>ভর্তি ফি (একবার)</span><b>৳৫০০</b></li>
                                        <li><span>বেসিক</span><b>৳১,৫০০/মাস</b></li>
                                        <li><span>স্ট্যান্ডার্ড</span><b>৳২,৫০০/মাস</b></li>
                                        <li><span>প্রিমিয়াম</span><b>৳৪,৫০০/মাস</b></li>
                                    </ul>
                                </div>
                                <div class="box">
                                    <h3>সাথে আনবেন</h3>
                                    <ul class="ticks">
                                        <li><i class="bi bi-check2-circle"></i>২ কপি পাসপোর্ট সাইজ ছবি</li>
                                        <li><i class="bi bi-check2-circle"></i>পরিচয়পত্রের কপি</li>
                                        <li><i class="bi bi-check2-circle"></i>ব্যায়ামের পোশাক ও জুতা</li>
                                        <li><i class="bi bi-check2-circle"></i>অসুখ থাকলে ডাক্তারের পরামর্শপত্র</li>
                                    </ul>
                                </div>
                                <div class="box cta-box">
                                    <h3>সাহায্য দরকার?</h3>
                                    <p>ফর্ম নিয়ে প্রশ্ন থাকলে ফোন করুন।</p>
                                    <a class="btn btn-main w-100" href="tel:+8801700000000"
                                        ><i class="bi bi-telephone-fill"></i> 01700-000000</a
                                    >
                                </div>
                            </aside>
                        </div>
                    </div>
                </div>
            </section>
        </main>
      