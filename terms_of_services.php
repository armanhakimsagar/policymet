<?php include('header.php') ?>


<style>
    

      .whatsapp-float {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        background-color: #25D366;
        border-radius: 50%;
        padding: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s;
      }
    
      .whatsapp-float:hover {
        transform: scale(1.1);
      }
    
      .whatsapp-float img {
        width: 40px;
        height: 40px;
      }
        .topbar-container {
            border-bottom: 1px solid #EDF1FF;
            padding: 15px 0;
        }
        .topbar-logo img {
            height: 70px;
        }
        .topbar-actions a {
            display: inline-block;
            margin-left: 15px;
            padding: 8px 16px;
            border: 1px solid #EDF1FF;
            border-radius: 8px;
            color: #000;
            text-decoration: none;
            font-weight: 500;
        }
        .topbar-actions img {
            height: 24px;
            margin-right: 8px;
            vertical-align: middle;
        }
</style>

<div class="container my-5">
    <!-- Bangla Terms Section -->
    <div class="text-center mb-4">
        <h2 class="section-title"><span class="px-3">সেবার শর্তাবলি</span></h2>
    </div>

    <div class="card p-4 mb-5 shadow-sm">
        <div class="card-body">
            <p>PolicyMet Limited-এ স্বাগতম ("আমরা," "আমাদের" অথবা "আমাদের কোম্পানি")...</p>
            
            <h5 class="mt-4">১. সেবার বিবরণ</h5>
            <p>PolicyMet Limited আপনাকে লাইসেন্সপ্রাপ্ত প্রোভাইডারের সঙ্গে সংযুক্ত করে...</p>

            <h5 class="mt-4">২. ডকুমেন্ট সরবরাহ</h5>
            <p>আমাদের সেবার অংশ হিসেবে...</p>

            <h5 class="mt-4">৩. অতিরিক্ত সেবা</h5>
            <p>PolicyMet Limited অতিরিক্ত ফিচার...</p>

            <h5 class="mt-4">৪. শর্তাবলির পরিবর্তন</h5>
            <p>আমরা যেকোনো সময় এই শর্তাবলি...</p>

            <h5 class="mt-4">৫. ব্যবহারকারীর দায়িত্ব</h5>
            <h6>৫.১ নিবন্ধনের শর্ত</h6>
            <p>আমাদের সেবার কিছু ফিচার ব্যবহারের জন্য...</p>

            <h6>৫.২ অ্যাকাউন্ট সুরক্ষা</h6>
            <p>আপনার অ্যাকাউন্টের নিরাপত্তার জন্য...</p>

            <h5 class="mt-4">৬. গ্রহণযোগ্য ব্যবহার</h5>
            <ul>
                <li>অবৈধ বা প্রতারণামূলক উদ্দেশ্যে ব্যবহার করবেন না।</li>
                <li>প্ল্যাটফর্মের কার্যক্রমে বিঘ্ন সৃষ্টি করবেন না।</li>
                <li>ছদ্মবেশ ধারণ করবেন না।</li>
                <li>রিভার্স ইঞ্জিনিয়ারিং করবেন না।</li>
                <li>ক্ষতিকর সফটওয়্যার আপলোড করবেন না।</li>
            </ul>

            <h5 class="mt-4">৭. কনটেন্ট ও যোগাযোগ</h5>
            <p>প্ল্যাটফর্মের সব কনটেন্ট শুধুমাত্র তথ্যের জন্য...</p>

            <h5 class="mt-4">৮. গোপনীয়তা</h5>
            <p>আপনার গোপনীয়তা আমাদের জন্য গুরুত্বপূর্ণ...</p>

            <h5 class="mt-4">৯. সেবার প্রাপ্যতা</h5>
            <p>আমরা চেষ্টা করি যেন সেবা নিরবিচারে চলমান থাকে...</p>

            <h5 class="mt-4">১০. দায়বদ্ধতার সীমাবদ্ধতা</h5>
            <ul>
                <li>লেনদেন সংক্রান্ত কোনো বিরোধ বা ক্ষতি।</li>
                <li>তথ্য ভুল হলে।</li>
                <li>সেবা বন্ধ বা সমস্যার কারণে ক্ষতি।</li>
            </ul>

            <h5 class="mt-4">১১. অ্যাক্সেস বাতিল</h5>
            <p>আমরা আপনার প্রবেশাধিকার বাতিল করতে পারি...</p>

            <h5 class="mt-4">১২. আইনগত বিচারব্যবস্থা</h5>
            <p>এই শর্তাবলি বাংলাদেশি আইনের আওতায় পরিচালিত হবে...</p>
        </div>
    </div>

    <!-- English Terms Section -->
    <div class="text-center mb-4">
        <h2 class="section-title"><span class="px-3">Terms of Service</span></h2>
    </div>

    <div class="card p-4 shadow-sm">
        <div class="card-body">
            <p>Welcome to PolicyMet Limited (“we,” “us,” or “our”)...</p>

            <h5 class="mt-4">1. Service Overview</h5>
            <p>PolicyMet Limited connects users with licensed Providers...</p>

            <h5 class="mt-4">2. Delivery of Documents</h5>
            <p>We may facilitate delivery of documents...</p>

            <h5 class="mt-4">3. Additional Services</h5>
            <p>We may offer additional services directly or through third parties...</p>

            <h5 class="mt-4">4. Updates to Terms</h5>
            <p>We reserve the right to update these Terms at any time...</p>

            <h5 class="mt-4">5. User Obligations</h5>
            <h6>5.1 Registration Requirements</h6>
            <p>You may need to create an account...</p>

            <h6>5.2 Account Security</h6>
            <p>You are responsible for safeguarding your account credentials...</p>

            <h5 class="mt-4">6. Acceptable Use</h5>
            <ul>
                <li>Do not use for illegal or fraudulent activities.</li>
                <li>Do not disrupt platform functionality.</li>
                <li>No impersonation of others.</li>
                <li>No reverse engineering.</li>
                <li>Do not upload malicious software.</li>
            </ul>

            <h5 class="mt-4">7. Content and Communication</h5>
            <p>Content is for informational purposes. We do not guarantee accuracy...</p>

            <h5 class="mt-4">8. Privacy</h5>
            <p>Please review our Privacy Policy for details on personal data handling...</p>

            <h5 class="mt-4">9. Service Availability</h5>
            <p>Service may occasionally be interrupted due to maintenance...</p>

            <h5 class="mt-4">10. Limitations of Liability</h5>
            <ul>
                <li>We are not liable for disputes with Providers.</li>
                <li>We are not responsible for inaccurate product details.</li>
                <li>We are not liable for platform downtime losses.</li>
            </ul>

            <h5 class="mt-4">11. Termination of Access</h5>
            <p>We may suspend access for policy violations...</p>

            <h5 class="mt-4">12. Governing Law</h5>
            <p>These Terms are governed by the laws of Bangladesh...</p>
        </div>
    </div>
</div>

<?php include('footer.php') ?>
