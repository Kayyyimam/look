<script setup>
import { Head, Link } from '@inertiajs/vue3'
</script>

<template>
    <Head title="Privacy Policy - Look.Tech" />

    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <Link href="/" class="inline-block mb-6">
                    <h1 class="text-4xl font-bold">
                        <span class="text-gray-900">Look</span><span class="text-blue-600">.Tech</span>
                    </h1>
                </Link>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Privacy Policy</h2>
                <p class="text-gray-600">Last Updated: December 8, 2024</p>
            </div>

            <!-- Content -->
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12">
                <div class="prose prose-blue max-w-none">
                    <!-- Introduction -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">1. Introduction</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            Look.Tech ("we", "us", or "our") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our platform.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            By using Look.Tech, you agree to the collection and use of information in accordance with this policy. If you do not agree with this policy, please do not use our platform.
                        </p>
                    </section>

                    <!-- Information We Collect -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">2. Information We Collect</h3>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-6">2.1 Personal Information</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">When you create an account, we collect:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Full name</li>
                            <li>Email address</li>
                            <li>Phone number</li>
                            <li>Password (encrypted)</li>
                            <li>Profile picture (optional)</li>
                            <li>Account type (client or freelancer)</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-6">2.2 Freelancer Verification Information</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">For freelancer verification, we collect:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Government-issued identification document</li>
                            <li>Proof of address</li>
                            <li>Bank account details (for payment processing)</li>
                            <li>Professional information (title, skills, experience)</li>
                            <li>Portfolio links and work samples</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-6">2.3 Service and Order Information</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">When you use our platform, we collect:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Service descriptions, images, and pricing</li>
                            <li>Order details and requirements</li>
                            <li>File attachments and deliverables</li>
                            <li>Messages and communications between users</li>
                            <li>Reviews and ratings</li>
                            <li>Payment transaction information</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-6">2.4 Automatically Collected Information</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">We automatically collect:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>IP address and device information</li>
                            <li>Browser type and version</li>
                            <li>Operating system</li>
                            <li>Pages visited and time spent on the platform</li>
                            <li>Referring website addresses</li>
                            <li>Clickstream data</li>
                        </ul>
                    </section>

                    <!-- How We Use Your Information -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">3. How We Use Your Information</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">We use your information to:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Create and manage your account</li>
                            <li>Verify freelancer identities and credentials</li>
                            <li>Process orders and payments</li>
                            <li>Facilitate communication between clients and freelancers</li>
                            <li>Display services and profiles on the platform</li>
                            <li>Send order updates and platform notifications</li>
                            <li>Prevent fraud and ensure platform security</li>
                            <li>Resolve disputes and provide customer support</li>
                            <li>Improve our platform and services</li>
                            <li>Comply with legal obligations</li>
                            <li>Send marketing communications (with your consent)</li>
                        </ul>
                    </section>

                    <!-- Payment Information -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">4. Payment Information</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            All payment transactions are processed through Paystack, our third-party payment processor. We do not store your full credit card information on our servers.
                        </p>
                        <p class="text-gray-700 leading-relaxed">
                            Paystack's use of your personal information is governed by their privacy policy. We receive only limited information necessary to process orders, such as transaction IDs and payment status.
                        </p>
                    </section>

                    <!-- Information Sharing -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">5. How We Share Your Information</h3>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.1 With Other Users</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">We share information between users to facilitate services:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Your profile information is visible to other users</li>
                            <li>Clients can see freelancer profiles, portfolios, and reviews</li>
                            <li>Freelancers can see client names and order requirements</li>
                            <li>Order details are shared between parties involved in the transaction</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.2 With Service Providers</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">We share information with trusted third parties who assist us:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Payment processing (Paystack)</li>
                            <li>Cloud hosting and storage</li>
                            <li>Email delivery services</li>
                            <li>Analytics and performance monitoring</li>
                            <li>Customer support tools</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.3 For Legal Reasons</h4>
                        <p class="text-gray-700 leading-relaxed mb-3">We may disclose your information:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>To comply with legal obligations or court orders</li>
                            <li>To enforce our Terms of Service</li>
                            <li>To protect our rights, property, or safety</li>
                            <li>To prevent fraud or illegal activity</li>
                            <li>With your consent or at your direction</li>
                        </ul>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">5.4 Business Transfers</h4>
                        <p class="text-gray-700 leading-relaxed">
                            If Look.Tech is involved in a merger, acquisition, or sale of assets, your information may be transferred. We will notify you before your information becomes subject to a different privacy policy.
                        </p>
                    </section>

                    <!-- Data Security -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">6. Data Security</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            We implement appropriate technical and organizational measures to protect your information:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>SSL/TLS encryption for data transmission</li>
                            <li>Encrypted storage of sensitive information</li>
                            <li>Regular security audits and updates</li>
                            <li>Access controls and authentication requirements</li>
                            <li>Secure payment processing through Paystack</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            However, no method of transmission over the internet is 100% secure. While we strive to protect your information, we cannot guarantee absolute security.
                        </p>
                    </section>

                    <!-- Data Retention -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">7. Data Retention</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            We retain your information for as long as necessary to:
                        </p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li>Provide our services to you</li>
                            <li>Comply with legal obligations</li>
                            <li>Resolve disputes and enforce agreements</li>
                            <li>Maintain financial records</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            If you close your account, we may retain certain information for legitimate business purposes and legal requirements. You can request deletion of your data by contacting us.
                        </p>
                    </section>

                    <!-- Your Rights -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">8. Your Rights and Choices</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">You have the right to:</p>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li><strong>Access:</strong> Request a copy of your personal information</li>
                            <li><strong>Correction:</strong> Update inaccurate or incomplete information</li>
                            <li><strong>Deletion:</strong> Request deletion of your account and data</li>
                            <li><strong>Portability:</strong> Request your data in a portable format</li>
                            <li><strong>Objection:</strong> Object to certain processing of your data</li>
                            <li><strong>Restriction:</strong> Request restriction of data processing</li>
                            <li><strong>Withdraw Consent:</strong> Withdraw consent for marketing communications</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            To exercise these rights, please contact us at privacy@look.tech. We will respond to your request within 30 days.
                        </p>
                    </section>

                    <!-- Cookies -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">9. Cookies and Tracking Technologies</h3>
                        <p class="text-gray-700 leading-relaxed mb-4">
                            We use cookies and similar technologies to enhance your experience, analyze usage, and deliver personalized content.
                        </p>

                        <h4 class="text-xl font-semibold text-gray-800 mb-3 mt-4">Types of Cookies We Use:</h4>
                        <ul class="list-disc pl-6 text-gray-700 space-y-2">
                            <li><strong>Essential Cookies:</strong> Required for platform functionality (authentication, security)</li>
                            <li><strong>Performance Cookies:</strong> Help us understand how users interact with our platform</li>
                            <li><strong>Functional Cookies:</strong> Remember your preferences and settings</li>
                        </ul>
                        <p class="text-gray-700 leading-relaxed mt-4">
                            You can control cookies through your browser settings. However, disabling cookies may affect platform functionality.
                        </p>
                    </section>

                    <!-- Third-Party Links -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">10. Third-Party Links</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Our platform may contain links to third-party websites (e.g., freelancer portfolios, GitHub, Behance). We are not responsible for the privacy practices of these external sites. We encourage you to review their privacy policies.
                        </p>
                    </section>

                    <!-- Children's Privacy -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">11. Children's Privacy</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Look.Tech is not intended for users under 18 years of age. We do not knowingly collect personal information from children. If you believe we have collected information from a child, please contact us immediately, and we will delete it.
                        </p>
                    </section>

                    <!-- International Data Transfers -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">12. International Data Transfers</h3>
                        <p class="text-gray-700 leading-relaxed">
                            Your information may be transferred to and processed in countries other than Nigeria, where data protection laws may differ. By using our platform, you consent to the transfer of your information to these locations. We ensure appropriate safeguards are in place to protect your data.
                        </p>
                    </section>

                    <!-- Changes to Privacy Policy -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">13. Changes to This Privacy Policy</h3>
                        <p class="text-gray-700 leading-relaxed">
                            We may update this Privacy Policy from time to time. We will notify you of significant changes by email or through a prominent notice on our platform. The "Last Updated" date at the top indicates when the policy was last revised.
                        </p>
                    </section>

                    <!-- Contact -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">14. Contact Us</h3>
                        <p class="text-gray-700 leading-relaxed mb-3">
                            If you have questions about this Privacy Policy or wish to exercise your rights, please contact us:
                        </p>
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <p class="text-gray-700 font-semibold mb-2">Look.Tech Privacy Team</p>
                            <p class="text-gray-700">Email: look.tech@gmail.com</p>
                            <p class="text-gray-700">Phone: +234 8088507688</p>
                        </div>
                    </section>

                    <!-- Consent -->
                    <section class="mb-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">15. Your Consent</h3>
                        <p class="text-gray-700 leading-relaxed">
                            By using Look.Tech, you consent to this Privacy Policy and agree to its terms. If you do not agree, please discontinue use of our platform.
                        </p>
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
