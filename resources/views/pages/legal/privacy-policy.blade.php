@extends('layouts.app', [
    'lang' => 'en-IN',
    'bodyAttributes' => 'data-clone-lang="en" data-clone-page="privacy-policy"',
    'pageClass' => 'page legal-page',
    'pageStyle' => '',
])

@section('head')
@include('pages.legal.head', [
    'title' => 'Privacy Policy',
    'description' => 'Read how Shrivastava Dental Clinic collects, uses, and protects your personal information.',
])
@endsection

@section('header')
@include('pages.home.header')
@endsection

@section('main')
<main class="page__body">
    <section class="legal u-bg-secondary">
        <div class="container container--size-default">
            <div class="legal__header">
                <h1 class="u-text-headings-large">Privacy Policy</h1>
                <p class="u-text-body-medium">Effective Date: December 10, 2026<br>Last Updated: December 10, 2026</p>
            </div>
            <div class="legal__content u-wysiwyg">
                <p>At Shrivastava Dental Clinic ("we", "our", "us", or "the Clinic"), we respect your privacy and are committed to protecting the personal information and medical information entrusted to us.</p>
                <p>This Privacy Policy describes how we collect, use, process, store, disclose, and safeguard your information when you visit our website, book an appointment, communicate with our team, make an online payment, or access our dental healthcare services.</p>
                <p>By accessing or using our website and services, you acknowledge that you have read and understood this Privacy Policy.</p>

                <h2>1. Information We Collect</h2>
                <p>We may collect different categories of information depending on how you interact with our website and clinic.</p>

                <h3>1.1 Personal Information</h3>
                <p>We may collect the following personal details:</p>
                <ul>
                    <li>Full name.</li>
                    <li>Mobile or telephone number.</li>
                    <li>Email address.</li>
                    <li>Residential or communication address, where required.</li>
                    <li>Age or date of birth, where relevant to dental care.</li>
                    <li>Other information voluntarily submitted through our website or communication channels.</li>
                </ul>

                <h3>1.2 Appointment and Enquiry Information</h3>
                <p>When you request an appointment or contact our clinic, we may collect:</p>
                <ul>
                    <li>Preferred appointment date and time.</li>
                    <li>Preferred dental treatment or service.</li>
                    <li>Appointment history and booking details.</li>
                    <li>Enquiry messages and communication records.</li>
                    <li>Relevant information required to coordinate your visit.</li>
                </ul>

                <h3>1.3 Medical and Dental Information</h3>
                <p>To provide appropriate dental care, we may collect relevant health information, including:</p>
                <ul>
                    <li>Dental and medical history.</li>
                    <li>Current dental concerns and symptoms.</li>
                    <li>Previous treatments and procedures.</li>
                    <li>Diagnostic reports, X-rays, and related records.</li>
                    <li>Treatment plans and clinical observations.</li>
                    <li>Other health information voluntarily provided during consultations.</li>
                </ul>
                <p>Such information is handled with appropriate confidentiality and used for legitimate healthcare-related purposes.</p>

                <h3>1.4 Payment and Transaction Information</h3>
                <p>If you make payments through our website, we or our authorised payment service provider may process information such as:</p>
                <ul>
                    <li>Transaction reference or payment ID.</li>
                    <li>Payment amount and transaction date.</li>
                    <li>Payment status.</li>
                    <li>Selected payment method.</li>
                    <li>Relevant billing information.</li>
                </ul>
                <p><strong>Important:</strong> Online payments may be processed through third-party payment gateways. Your sensitive payment credentials, such as card numbers, CVV, UPI PINs, and banking passwords, are generally handled directly by the payment provider. We do not intend to collect or store these credentials on our website.</p>

                <h3>1.5 Technical and Website Usage Information</h3>
                <p>When you visit our website, certain technical information may be collected automatically, including:</p>
                <ul>
                    <li>IP address.</li>
                    <li>Browser type and version.</li>
                    <li>Device and operating system information.</li>
                    <li>Pages visited and time spent on the website.</li>
                    <li>Website interaction and navigation data.</li>
                    <li>Cookies and similar tracking information.</li>
                </ul>
                <p>This information helps us maintain website functionality, security, and performance.</p>

                <h2>2. How We Use Your Information</h2>
                <p>We collect and process information only for legitimate purposes connected with our operations and services.</p>
                <p>Your information may be used to:</p>
                <ol>
                    <li>Schedule, confirm, manage, and update dental appointments.</li>
                    <li>Respond to enquiries and provide requested information.</li>
                    <li>Provide dental consultations, treatments, and related healthcare services.</li>
                    <li>Maintain patient records and treatment histories.</li>
                    <li>Process payments and verify transaction status.</li>
                    <li>Communicate appointment reminders, confirmations, cancellations, and updates.</li>
                    <li>Address complaints, service requests, and payment-related issues.</li>
                    <li>Improve our website, services, and patient experience.</li>
                    <li>Maintain website security and prevent fraudulent or unauthorised activities.</li>
                    <li>Comply with applicable legal, regulatory, and professional obligations.</li>
                </ol>
                <p>We will not use your personal information for purposes unrelated to the purposes described above without an appropriate lawful basis or consent, where required.</p>

                <h2>3. Legal Basis and Consent</h2>
                <p>We process personal information in accordance with applicable Indian data-protection laws, including the Digital Personal Data Protection Act, 2023, and applicable rules and requirements in force.</p>
                <p>Depending on the circumstances, information may be processed based on:</p>
                <ul>
                    <li>Your consent.</li>
                    <li>Your request to provide a service or schedule an appointment.</li>
                    <li>Legitimate healthcare and administrative requirements, where legally permitted.</li>
                    <li>Compliance with applicable legal obligations.</li>
                    <li>Other lawful grounds recognised under applicable legislation.</li>
                </ul>
                <p>Where consent is required, we will seek it in an appropriate manner. You may withdraw your consent where applicable, subject to legal and operational requirements.</p>
                <p>Withdrawal of consent may affect our ability to provide certain services.</p>

                <h2>4. Disclosure and Sharing of Information</h2>
                <p>We respect the confidentiality of your information and do not sell or rent personal information to third parties.</p>
                <p>However, information may be shared in limited circumstances, including:</p>

                <h3>4.1 Payment Gateway Providers</h3>
                <p>We may use authorised third-party payment service providers to facilitate online transactions, verify payments, and process refunds.</p>
                <p>Payment information shared with these providers is subject to their respective privacy policies and security practices.</p>

                <h3>4.2 Healthcare Professionals</h3>
                <p>Relevant patient information may be shared with authorised healthcare professionals or specialists when necessary for consultation, diagnosis, treatment, or continuity of care.</p>

                <h3>4.3 Website and Technology Service Providers</h3>
                <p>We may work with trusted third-party providers for:</p>
                <ul>
                    <li>Website hosting and maintenance.</li>
                    <li>Website analytics.</li>
                    <li>Appointment management.</li>
                    <li>Communication services.</li>
                    <li>Website security and technical support.</li>
                </ul>
                <p>These providers may process relevant information on our behalf, subject to applicable contractual and legal safeguards.</p>

                <h3>4.4 Legal and Regulatory Authorities</h3>
                <p>We may disclose information where required by law, court orders, regulatory authorities, or other legally authorised requests.</p>

                <h3>4.5 Business and Operational Requirements</h3>
                <p>Information may be shared where necessary to protect the rights, safety, property, and legitimate interests of the Clinic, patients, or other individuals, subject to applicable law.</p>

                <h2>5. Payment Security</h2>
                <p>Online payments made through our website may be facilitated by a third-party payment gateway.</p>
                <p>We take reasonable steps to ensure that payment transactions are handled through authorised payment service providers.</p>
                <p>Please note:</p>
                <ul>
                    <li>We do not ask patients to disclose their UPI PIN, banking password, CVV, or OTP to our clinic representatives.</li>
                    <li>Sensitive payment credentials should only be entered through the authorised payment provider's secure interface.</li>
                    <li>Payment confirmation may be received through the payment gateway.</li>
                    <li>Transaction records may be maintained for accounting, reconciliation, refunds, and legal purposes.</li>
                </ul>
                <p>We are not responsible for security practices or technical issues occurring entirely within third-party payment platforms, although we will reasonably assist patients in addressing payment-related concerns.</p>

                <h2>6. Cookies and Tracking Technologies</h2>
                <p>Our website may use cookies and similar technologies to improve browsing functionality and understand how visitors interact with our website.</p>
                <p>Cookies may be used for:</p>
                <ul>
                    <li>Essential website functionality.</li>
                    <li>Remembering user preferences.</li>
                    <li>Understanding website traffic and performance.</li>
                    <li>Improving website navigation and user experience.</li>
                    <li>Website security and fraud prevention.</li>
                </ul>
                <p>You may manage or disable cookies through your browser settings.</p>
                <p>Please note that disabling certain cookies may affect some website features.</p>
                <p>Where legally required, we will provide appropriate information and obtain consent for non-essential cookies or similar technologies.</p>

                <h2>7. Data Storage and Retention</h2>
                <p>We retain personal and medical information only for as long as reasonably necessary for the purposes for which it was collected, or as required under applicable laws and professional obligations.</p>
                <p>Retention periods may depend on:</p>
                <ul>
                    <li>The nature of the information.</li>
                    <li>The type of dental treatment provided.</li>
                    <li>Applicable medical record retention requirements.</li>
                    <li>Accounting and transaction requirements.</li>
                    <li>Legal and regulatory obligations.</li>
                    <li>The resolution of complaints or disputes.</li>
                </ul>
                <p>When information is no longer required, we take reasonable steps to securely delete or anonymise it, subject to applicable retention requirements.</p>

                <h2>8. Information Security</h2>
                <p>We implement reasonable technical, organisational, and administrative safeguards to protect personal information against:</p>
                <ul>
                    <li>Unauthorised access.</li>
                    <li>Accidental loss or destruction.</li>
                    <li>Unauthorised disclosure.</li>
                    <li>Alteration or misuse.</li>
                    <li>Other security-related risks.</li>
                </ul>
                <p>Access to patient information is limited to authorised personnel who require the information for legitimate professional or operational purposes.</p>
                <p>Although we take reasonable precautions, no internet-based system or electronic storage method can be guaranteed to be completely secure.</p>

                <h2>9. Your Rights and Choices</h2>
                <p>Subject to applicable laws, you may have the right to:</p>
                <ul>
                    <li>Request information about the personal data we process.</li>
                    <li>Request correction or updating of inaccurate information.</li>
                    <li>Request completion of incomplete information.</li>
                    <li>Request erasure of personal information where legally permissible.</li>
                    <li>Withdraw consent where processing is based on consent.</li>
                    <li>Raise concerns regarding the processing of your personal information.</li>
                    <li>Exercise applicable grievance redressal rights.</li>
                    <li>Nominate another individual to exercise applicable rights in accordance with law.</li>
                </ul>
                <p>To exercise these rights, you may contact us using the details provided in the Contact Information section.</p>
                <p>We may need to verify your identity before responding to certain requests.</p>
                <p>Certain information may be retained where required by law or necessary for legitimate medical, financial, or regulatory purposes.</p>

                <h2>10. Children's Privacy</h2>
                <p>We understand the importance of protecting children's personal and medical information.</p>
                <p>Where personal information relating to a child is collected, we will follow applicable legal requirements concerning parental or lawful guardian consent and the processing of children's data.</p>
                <p>A parent or legal guardian may contact us regarding information collected about their child, subject to applicable law.</p>

                <h2>11. Third-Party Websites and External Links</h2>
                <p>Our website may contain links to external platforms and services, including:</p>
                <ul>
                    <li>Google Maps.</li>
                    <li>WhatsApp.</li>
                    <li>Instagram and other social media platforms.</li>
                    <li>Third-party payment gateways.</li>
                    <li>Other external websites and services.</li>
                </ul>
                <p>These platforms operate independently and may have their own privacy policies, data collection practices, and security procedures.</p>
                <p>We encourage visitors to review the relevant third-party privacy policies before sharing personal information through those platforms.</p>

                <h2>12. Marketing and Communication</h2>
                <p>We may contact you regarding appointments, treatment-related updates, payment confirmations, and other service-related matters.</p>
                <p>Where applicable, we may also send promotional or informational communications with the appropriate consent.</p>
                <p>You may opt out of non-essential promotional communications by contacting us or using an available unsubscribe mechanism.</p>
                <p>Opting out of promotional communication will not prevent us from sending essential appointment, payment, or service-related notifications.</p>

                <h2>13. Changes to This Privacy Policy</h2>
                <p>We reserve the right to modify or update this Privacy Policy from time to time to reflect changes in our services, technology, business practices, or applicable laws.</p>
                <p>Any revised version will be published on this page with an updated revision date.</p>
                <p>We encourage visitors to review this page periodically.</p>

                <h2>14. Contact Information and Grievance Redressal</h2>
                <p>If you have any questions, requests, complaints, or concerns regarding this Privacy Policy or the processing of your personal information, please contact us:</p>
                <p>
                    <strong>Shrivastava Dental Clinic</strong><br>
                    Email: <a href="mailto:kritiacshrivastava92@gmail.com">kritiacshrivastava92@gmail.com</a><br>
                    Phone: <a href="tel:+917796376170">+91 7796376170</a><br>
                    Address: Wadala Naka, Renuka Nagar, Nashik, Maharashtra 422001
                </p>
                <p><strong>Privacy and Grievance Contact:</strong> Dr. Kriti Shrivastava, Shrivastava Dental Clinic</p>
                <p>We will make reasonable efforts to review and address privacy-related requests and complaints within the timeframes prescribed under applicable law.</p>

                <p><strong>By using our website and services, you acknowledge that you have read this Privacy Policy. Where consent is required, it will be obtained separately through an appropriate mechanism.</strong></p>
            </div>
        </div>
    </section>
</main>
@endsection

@section('footer')
@include('pages.home.footer')
@endsection
