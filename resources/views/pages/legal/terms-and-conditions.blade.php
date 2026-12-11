@extends('layouts.app', [
    'lang' => 'en-IN',
    'bodyAttributes' => 'data-clone-lang="en" data-clone-page="terms-and-conditions"',
    'pageClass' => 'page legal-page',
    'pageStyle' => '',
])

@section('head')
@include('pages.legal.head', [
    'title' => 'Terms & Conditions',
    'description' => 'Read the terms and conditions for using the Shrivastava Dental Clinic website and services.',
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
                <h1 class="u-text-headings-large">Terms &amp; Conditions</h1>
                <p class="u-text-body-medium">Effective Date: December 10, 2026<br>Last Updated: December 10, 2026</p>
            </div>
            <div class="legal__content u-wysiwyg">
                <p>Welcome to the official website of <strong>Shrivastava Dental Clinic</strong>.</p>
                <p>These Terms &amp; Conditions govern your access to and use of our website, appointment booking facilities, online payment services, and other information and services provided through our platform.</p>
                <p>By accessing, browsing, or using this website, you agree to comply with these Terms &amp; Conditions. If you do not agree with any part of these terms, please discontinue using the website.</p>

                <h2>1. About Our Website and Services</h2>
                <p>Shrivastava Dental Clinic provides information about its dental healthcare services, treatments, facilities, appointment procedures, and related offerings through this website.</p>
                <p>The website is intended to:</p>
                <ul>
                    <li>Provide information about available dental services.</li>
                    <li>Allow visitors to submit appointment requests.</li>
                    <li>Enable patients to contact the clinic.</li>
                    <li>Facilitate online payments, where available.</li>
                    <li>Share general dental healthcare information.</li>
                    <li>Provide updates regarding clinic services and facilities.</li>
                </ul>
                <p>The information published on this website is intended for general informational purposes and should not be considered a substitute for professional dental consultation.</p>

                <h2>2. Eligibility and Use of Website</h2>
                <p>By using this website, you confirm that:</p>
                <ul>
                    <li>You are legally capable of entering into a binding agreement, or you are accessing the website under the supervision or with the involvement of a parent or lawful guardian where required.</li>
                    <li>The information you provide is accurate and complete to the best of your knowledge.</li>
                    <li>You will use the website only for lawful purposes.</li>
                    <li>You will not misuse the website or attempt to interfere with its functionality, security, or availability.</li>
                </ul>
                <p>We reserve the right to restrict access where misuse, fraudulent activity, or violations of these Terms &amp; Conditions are identified.</p>

                <h2>3. Appointment Booking and Confirmation</h2>
                <p>Our website may provide an appointment request or booking facility.</p>
                <p>When submitting an appointment request, you may be required to provide your name, contact details, preferred appointment date, time, and relevant information.</p>
                <p>Please note:</p>
                <ol>
                    <li>Submitting an appointment request does not automatically guarantee an appointment.</li>
                    <li>Appointments are subject to availability and confirmation by the clinic.</li>
                    <li>The clinic may contact you to verify details or suggest an alternative appointment time.</li>
                    <li>Patients are requested to arrive at the clinic at the scheduled time.</li>
                    <li>Delays, emergencies, or unforeseen clinical circumstances may result in appointment rescheduling.</li>
                    <li>The clinic reserves the right to modify or cancel appointments when reasonably necessary.</li>
                </ol>
                <p>An appointment will be considered confirmed only when confirmation has been communicated through an authorised clinic communication channel.</p>

                <h2>4. Dental Services and Treatment</h2>
                <p>Shrivastava Dental Clinic offers various dental treatments and healthcare services depending on clinical requirements and availability.</p>
                <p>All treatments are subject to:</p>
                <ul>
                    <li>Professional dental evaluation.</li>
                    <li>Patient-specific medical and dental history.</li>
                    <li>Clinical examination and diagnosis.</li>
                    <li>Treatment suitability and availability.</li>
                    <li>Informed consent, where required.</li>
                    <li>Applicable professional and healthcare standards.</li>
                </ul>
                <p>The type, duration, cost, and expected outcome of treatment may differ from one patient to another.</p>
                <p>No treatment outcome can be guaranteed, as individual results depend on several clinical and personal factors.</p>
                <p>The clinic may recommend alternative treatments or modify treatment plans based on professional judgment and the patient's clinical condition.</p>

                <h2>5. Medical Disclaimer</h2>
                <p>All dental and healthcare-related content published on this website is provided for general educational and informational purposes.</p>
                <p>It does not constitute:</p>
                <ul>
                    <li>A professional dental diagnosis.</li>
                    <li>A personalised treatment recommendation.</li>
                    <li>A substitute for an in-person dental examination.</li>
                    <li>An emergency medical service.</li>
                    <li>A guarantee of treatment results.</li>
                </ul>
                <p>Visitors should consult a qualified dental professional regarding their specific dental concerns.</p>
                <p>In case of severe dental pain, facial swelling, uncontrolled bleeding, serious injury, or another urgent medical concern, please seek appropriate immediate medical or dental assistance rather than relying on website information or online communication.</p>

                <h2>6. Fees, Pricing, and Treatment Estimates</h2>
                <p>The cost of dental procedures and services may vary depending on the patient's clinical condition, treatment requirements, materials, and complexity of the procedure.</p>
                <p>Any prices or estimates displayed on the website are subject to confirmation by the clinic.</p>
                <p>The clinic may:</p>
                <ul>
                    <li>Provide an estimated treatment cost following consultation.</li>
                    <li>Revise estimates if additional procedures become clinically necessary.</li>
                    <li>Communicate applicable charges before treatment.</li>
                    <li>Update service prices when required.</li>
                </ul>
                <p>Patients are encouraged to clarify the total estimated cost, payment schedule, and any additional charges with the clinic before proceeding with treatment.</p>

                <h2>7. Online Payments and Payment Gateway</h2>
                <p>Our website may provide an online payment facility through an authorised third-party payment gateway.</p>
                <p>By initiating an online transaction, you agree to the applicable payment provider's terms, conditions, and privacy policy.</p>

                <h3>7.1 Accepted Payment Methods</h3>
                <p>Available payment methods may include:</p>
                <ul>
                    <li>UPI.</li>
                    <li>Debit cards.</li>
                    <li>Credit cards.</li>
                    <li>Net banking.</li>
                    <li>Other payment methods supported by the payment gateway.</li>
                </ul>
                <p>The actual payment options displayed during checkout will depend on the payment provider.</p>

                <h3>7.2 Payment Processing</h3>
                <ul>
                    <li>Payments are processed through the selected payment gateway.</li>
                    <li>The clinic may receive transaction references, payment confirmation, and payment status.</li>
                    <li>Payment confirmation is subject to successful processing by the payment provider.</li>
                    <li>Patients should not share OTPs, UPI PINs, CVVs, or banking passwords with clinic personnel.</li>
                    <li>The clinic does not guarantee uninterrupted availability of third-party payment services.</li>
                </ul>

                <h3>7.3 Failed or Pending Transactions</h3>
                <p>In certain circumstances, a transaction may show as pending, failed, or unsuccessful even when an amount has been temporarily deducted from your bank account.</p>
                <p>In such cases:</p>
                <ol>
                    <li>Check the transaction status with your bank or payment provider.</li>
                    <li>Contact the clinic with the transaction reference if the issue remains unresolved.</li>
                    <li>Avoid repeatedly making payments for the same booking until the transaction status is clarified.</li>
                </ol>
                <p>Any refund for a failed or duplicate transaction will be handled in accordance with the applicable payment provider's procedures and the clinic's refund policy.</p>

                <h3>7.4 Payment Confirmation</h3>
                <p>Patients should retain payment receipts, transaction IDs, or other confirmation details for future reference.</p>
                <p>The clinic may verify payment status before confirming an appointment or proceeding with a paid service.</p>

                <h2>8. Cancellation, Rescheduling, and Refunds</h2>
                <p>Appointment cancellations, rescheduling requests, and payment refunds are subject to the clinic's applicable Refund &amp; Cancellation Policy.</p>
                <p>Patients are advised to review that policy before making any payment.</p>
                <p>The following general conditions apply:</p>
                <ul>
                    <li>Cancellation requests should be communicated through authorised clinic contact channels.</li>
                    <li>Rescheduling is subject to appointment availability.</li>
                    <li>Refund eligibility depends on the nature of the payment and the applicable refund policy.</li>
                    <li>Refunds for eligible transactions will generally be initiated through the original payment method, wherever supported.</li>
                    <li>Bank or payment gateway processing times may affect the time taken for the refunded amount to appear in the patient's account.</li>
                    <li>Services already provided or completed may not be eligible for a refund, subject to applicable law and the clinic's disclosed policy.</li>
                </ul>
                <p>For specific cancellation or refund requests, please contact the clinic directly.</p>

                <h2>9. Patient Responsibilities</h2>
                <p>Patients using our website or services are expected to:</p>
                <ol>
                    <li>Provide accurate personal and contact information.</li>
                    <li>Share relevant medical and dental history honestly.</li>
                    <li>Inform the dentist about existing medical conditions, allergies, and medications.</li>
                    <li>Follow professional instructions and recommended aftercare guidance.</li>
                    <li>Attend appointments on time or inform the clinic in advance about cancellations.</li>
                    <li>Make payments through authorised payment channels.</li>
                    <li>Maintain respectful communication with clinic personnel.</li>
                </ol>
                <p>Failure to provide relevant medical information may affect clinical assessment and treatment decisions.</p>

                <h2>10. Privacy and Confidentiality</h2>
                <p>We respect the privacy of our patients and visitors.</p>
                <p>Personal, medical, appointment, and payment-related information is handled in accordance with our Privacy Policy and applicable data-protection laws.</p>
                <p>By using our website and services, you acknowledge that information may be collected and processed for appointment management, dental healthcare, payment processing, communication, and other disclosed legitimate purposes.</p>
                <p>Please refer to our <a href="{{ route('privacy-policy') }}">Privacy Policy</a> for detailed information about data collection, usage, storage, security, and applicable privacy rights.</p>

                <h2>11. Intellectual Property Rights</h2>
                <p>Unless otherwise stated, the content available on this website, including:</p>
                <ul>
                    <li>Text and written material.</li>
                    <li>Logos and brand elements.</li>
                    <li>Images and photographs.</li>
                    <li>Graphics and illustrations.</li>
                    <li>Website design and layout.</li>
                    <li>Videos and multimedia content.</li>
                </ul>
                <p>is owned by, licensed to, or otherwise lawfully used by Shrivastava Dental Clinic.</p>
                <p>Visitors may access and view the content for personal and non-commercial purposes.</p>
                <p>You may not reproduce, copy, distribute, modify, publish, or commercially exploit website content without prior written permission from the relevant rights holder.</p>
                <p>Unauthorised use may result in appropriate legal action.</p>

                <h2>12. Third-Party Links and Services</h2>
                <p>Our website may include links or integrations with third-party websites and platforms, including payment gateways, social media platforms, mapping services, and communication applications.</p>
                <p>These services are operated independently and are governed by their respective terms and policies.</p>
                <p>Shrivastava Dental Clinic does not control the availability, accuracy, security, or content of external platforms.</p>
                <p>Your use of third-party services is at your own discretion and subject to their applicable terms.</p>

                <h2>13. Website Availability and Technical Issues</h2>
                <p>We make reasonable efforts to ensure that our website remains accessible and functional.</p>
                <p>However, we do not guarantee uninterrupted or error-free availability.</p>
                <p>The website may occasionally be unavailable due to:</p>
                <ul>
                    <li>Scheduled maintenance.</li>
                    <li>Technical failures.</li>
                    <li>Hosting or server issues.</li>
                    <li>Internet connectivity problems.</li>
                    <li>Security-related interruptions.</li>
                    <li>Third-party service disruptions.</li>
                    <li>Other circumstances beyond our reasonable control.</li>
                </ul>
                <p>We reserve the right to update, suspend, modify, or discontinue any website feature when necessary.</p>

                <h2>14. Limitation of Liability</h2>
                <p>To the extent permitted under applicable law, Shrivastava Dental Clinic shall not be liable for:</p>
                <ul>
                    <li>Temporary website interruptions or technical errors.</li>
                    <li>Issues arising from third-party websites or payment platforms.</li>
                    <li>Inaccuracies in general informational website content.</li>
                    <li>Losses resulting from incorrect information voluntarily provided by users.</li>
                    <li>Unauthorised access resulting from circumstances beyond reasonable control despite appropriate safeguards.</li>
                </ul>
                <p>Nothing in these Terms &amp; Conditions excludes or limits any liability that cannot legally be excluded or limited, including applicable professional duties and patient rights.</p>
                <p>These Terms do not replace or restrict any rights or remedies available to patients under applicable law.</p>

                <h2>15. Indemnification</h2>
                <p>To the extent permitted by law, users agree to be responsible for losses or claims arising directly from their unlawful use of the website, fraudulent activities, or intentional violation of these Terms &amp; Conditions.</p>
                <p>Nothing in this section limits any rights available to users under applicable consumer-protection or other laws.</p>

                <h2>16. Modification of Terms</h2>
                <p>Shrivastava Dental Clinic reserves the right to modify, update, or revise these Terms &amp; Conditions at any time.</p>
                <p>Revised terms will be published on this page with an updated revision date.</p>
                <p>Continued use of the website after changes are published will be subject to the revised terms, to the extent permitted by applicable law.</p>

                <h2>17. Governing Law and Jurisdiction</h2>
                <p>These Terms &amp; Conditions shall be governed by and interpreted in accordance with the laws of India.</p>
                <p>Any disputes arising from the use of this website or related services shall be subject to the jurisdiction of the competent courts having jurisdiction over the location of the clinic, subject to applicable law.</p>
                <p>Nothing in this section limits any mandatory consumer rights or legal remedies available under applicable legislation.</p>

                <h2>18. Contact Information</h2>
                <p>For questions, appointment-related concerns, payment issues, or clarification regarding these Terms &amp; Conditions, please contact:</p>
                <p>
                    <strong>Shrivastava Dental Clinic</strong><br>
                    Email: <a href="mailto:kritiacshrivastava92@gmail.com">kritiacshrivastava92@gmail.com</a><br>
                    Phone: <a href="tel:+917796376170">+91 7796376170</a><br>
                    Address: Wadala Naka, Renuka Nagar, Nashik, Maharashtra 422001<br>
                    Website: <a href="https://shrivastavadental.in" target="_blank" rel="noopener noreferrer">https://shrivastavadental.in</a>
                </p>
                <p>Our team will make reasonable efforts to respond to your queries and assist you.</p>

                <p><strong>By accessing or using this website, you acknowledge that you have read and agree to these Terms &amp; Conditions, subject to applicable law.</strong></p>
            </div>
        </div>
    </section>
</main>
@endsection

@section('footer')
@include('pages.home.footer')
@endsection
