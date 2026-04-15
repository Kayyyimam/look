<script setup>
import { Head, Link } from '@inertiajs/vue3'
</script>

<template>
    <Head title="Terms of Service - Look.Tech" />

    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <Link href="/" class="inline-block mb-6">
                    <h1 class="text-4xl font-bold">
                        <span class="text-gray-900">Look</span><span class="text-blue-600">.Tech</span>
                    </h1>
                </Link>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Terms of Service</h2>
                <p class="text-gray-600">Last Updated: December 8, 2024</p>
            </div>

            <!-- Content -->
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                <div class="prose prose-blue max-w-none">
                    <!-- Introduction -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">1. Agreement to Terms</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            By accessing and using Look.Tech ("Platform", "Service", "we", "us", or "our"), you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our platform.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Look.Tech is a Nigerian digital services marketplace that connects clients with verified freelancers. These terms govern your use of our platform, whether you are a client seeking services or a freelancer offering services.
                        </p>
                    </section>

                    <!-- Account Registration -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">2. Account Registration</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">When you create an account on Look.Tech, you agree to:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Provide accurate, current, and complete information</li>
                            <li>Maintain and update your information to keep it accurate</li>
                            <li>Maintain the security of your password and account</li>
                            <li>Accept responsibility for all activities under your account</li>
                            <li>Notify us immediately of any unauthorized use of your account</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            You must be at least 18 years old to create an account. You may not use another person's account without permission.
                        </p>
                    </section>

                    <!-- User Roles -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">3. User Roles and Responsibilities</h3>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-6">3.1 Freelancers</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">As a freelancer, you agree to:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Complete the verification process by submitting valid identification documents</li>
                            <li>Provide accurate information about your skills, experience, and qualifications</li>
                            <li>Deliver services as described in your service listings</li>
                            <li>Meet agreed-upon deadlines and quality standards</li>
                            <li>Communicate professionally with clients</li>
                            <li>Not share contact information to bypass platform fees</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-6">3.2 Clients</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">As a client, you agree to:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Provide clear requirements and instructions for services</li>
                            <li>Make payments through the platform's secure payment system</li>
                            <li>Review and respond to delivered work in a timely manner</li>
                            <li>Communicate respectfully with freelancers</li>
                            <li>Not request services that violate our policies or applicable laws</li>
                        </ul>
                    </section>

                    <!-- Services and Payments -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">4. Services and Payments</h3>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">4.1 Service Creation</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            Only verified freelancers may create and publish services. Services must be accurately described and priced. Look.Tech reserves the right to remove services that violate our policies.
                        </p>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">4.2 Payment Processing</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            All payments are processed through Paystack, our secure payment gateway. When you place an order:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Payment is held in escrow until the client accepts the delivered work</li>
                            <li>A 10% platform commission is charged on all orders</li>
                            <li>Funds are released to the freelancer once the order is marked as completed</li>
                            <li>Refunds may be issued in cases of disputes resolved in the client's favor</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">4.3 Platform Fees</h4>
                        <p class="text-gray-700 leading-relaxed">
                            Look.Tech charges a 10% commission on all completed orders. This fee covers platform maintenance, payment processing, dispute resolution, and customer support.
                        </p>
                    </section>

                    <!-- Order Management -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">5. Order Management</h3>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.1 Order Process</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            Orders follow this lifecycle: Pending → Active → Delivered → Completed. Orders may also be cancelled or disputed at various stages.
                        </p>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.2 Cancellations</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            Either party may cancel an order under the following conditions:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Before the freelancer begins work (full refund)</li>
                            <li>By mutual agreement between client and freelancer</li>
                            <li>If the freelancer is unable to complete the work</li>
                            <li>For violation of platform policies</li>
                        </ul>



                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.3 Disputes</h4>
                        <p class="text-gray-700 leading-relaxed">
                            If a dispute arises, either party may escalate to Look.Tech administration for resolution. Our team will review all evidence and make a fair decision, which may include refunds, partial payments, or requiring additional work.
                        </p>
                    </section>

                    <!-- Prohibited Activities -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">6. Prohibited Activities</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">You may not:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Use the platform for any illegal purpose</li>
                            <li>Post false, misleading, or fraudulent content</li>
                            <li>Harass, abuse, or harm other users</li>
                            <li>Attempt to bypass platform fees by conducting transactions outside the platform</li>
                            <li>Create multiple accounts to manipulate ratings or reviews</li>
                            <li>Use automated systems to access the platform</li>
                            <li>Infringe on intellectual property rights</li>
                            <li>Share login credentials with others</li>
                            <li>Engage in any activity that disrupts the platform</li>
                        </ul>
                    </section>

                    <!-- Intellectual Property -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">7. Intellectual Property</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            All content on Look.Tech, including text, graphics, logos, and software, is the property of Look.Tech or its licensors and is protected by Nigerian and international copyright laws.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            When you upload content to the platform, you grant Look.Tech a non-exclusive, worldwide license to use, display, and distribute that content for the purpose of operating and promoting the platform.
                        </p>
                    </section>

                    <!-- Verification and Trust -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">8. Verification and Trust & Safety</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            Look.Tech implements a verification system to ensure platform safety:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Freelancers must submit government-issued ID and proof of address</li>
                            <li>Verification is reviewed by our administration team</li>
                            <li>We reserve the right to reject verification for any reason</li>
                            <li>Verified status may be revoked for policy violations</li>
                            <li>Users may be banned for serious or repeated violations</li>
                        </ul>
                    </section>

                    <!-- Limitation of Liability -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">9. Limitation of Liability</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Look.Tech acts as a marketplace platform connecting freelancers and clients. We are not responsible for:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>The quality, safety, or legality of services offered</li>
                            <li>The truth or accuracy of user listings or profiles</li>
                            <li>The ability of freelancers to complete services</li>
                            <li>The ability of clients to pay for services</li>
                            <li>Any interactions between users outside the platform</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            To the maximum extent permitted by law, Look.Tech shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of the platform.
                        </p>
                    </section>

                    <!-- Termination -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">10. Termination</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            We reserve the right to suspend or terminate your account at any time for:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Violation of these Terms of Service</li>
                            <li>Fraudulent or illegal activity</li>
                            <li>Providing false information</li>
                            <li>Behavior that harms other users or the platform</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            You may close your account at any time. Upon termination, you will lose access to your account and any pending orders or funds must be resolved.
                        </p>
                    </section>

                    <!-- Changes to Terms -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">11. Changes to Terms</h3>
                        <p class="text-gray-700 leading-relaxed">
                            We reserve the right to modify these Terms of Service at any time. We will notify users of significant changes via email or platform notification. Your continued use of the platform after changes constitutes acceptance of the modified terms.
                        </p>
                    </section>

                    <!-- Governing Law -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">12. Governing Law</h3>
                        <p class="text-gray-700 leading-relaxed">
                            These Terms of Service are governed by the laws of the Federal Republic of Nigeria. Any disputes arising from these terms shall be resolved in Nigerian courts.
                        </p>
                    </section>

                    <!-- Contact -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">13. Contact Information</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            If you have questions about these Terms of Service, please contact us at:
                        </p>
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <p class="text-gray-700 font-semibold mb-2">Look.Tech Support</p>
                            <p class="text-gray-700">Email: look.tech@gmail.com</p>
                            <p class="text-gray-700">Phone: +234 8088507688</p>
                        </div>
                    </section>
                </div>

                <!-- Back Button -->
                <div class="mt-12 pt-8 border-t border-gray-200 text-center">
                    <Link
                        href="/register"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to Registration
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.prose h3 {
    margin-top: 2rem;
}
.prose h4 {
    margin-top: 1.5rem;
}
</style>
