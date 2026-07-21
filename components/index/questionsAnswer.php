<!-- questions answers  -->

<?php
$faqs = [
    [
        "question" => "What services does Sreesphere offer?",
        "answer" => "Sreespheree offers reiki healing, theta healing, chakra alignment, meditation workshops, and online spiritual courses."
    ],
    [
        "question" => "Can I book a personal healing session?",
        "answer" => "Yes, you can book a personal healing session through our website or by contacting our support team."
    ],
    [
        "question" => "What is the refund policy for retreats?",
        "answer" => "We regret to inform you that retreat payments are non-refundable. However, you can exchange the retreat booking for access to our online classes or other services."
    ],
    [
        "question" => "How do I join an online class?",
        "answer" => "You can join an online class by registering on our website and selecting your preferred session from the available options."
    ],
    [
        "question" => "Are the sessions suitable for beginners?",
        "answer" => "Yes, all our sessions are designed to accommodate beginners as well as advanced practitioners."
    ],
    [
        "question" => "What payment methods do you accept?",
        "answer" => "We accept all major credit cards, debit cards, net banking, and popular payment gateways like Razorpay."
    ],
    [
        "question" => "Do you provide certification for courses?",
        "answer" => "Yes, we provide a certificate of completion for selected courses and workshops."
    ],
    [
        "question" => "Can I reschedule my session if I miss it?",
        "answer" => "Yes, you can reschedule your session by contacting our support team at least 24 hours before the scheduled time."
    ],
    [
        "question" => "How do I contact customer support?",
        "answer" => "You can contact us via email at support@Sreespheree.com or through the contact form on our website."
    ],
    [
        "question" => "Are your healing sessions conducted in-person or online?",
        "answer" => "We offer both in-person and online healing sessions, depending on your preference."
    ],
    [
        "question" => "Is there an age limit for attending your workshops?",
        "answer" => "Our workshops are open to individuals of all age groups above 16 years."
    ],
    [
        "question" => "What is the duration of your online classes?",
        "answer" => "The duration of the online class depends upon the course being taken."
    ],
    [
        "question" => "Can I gift a session or workshop to someone else?",
        "answer" => "Yes, you can gift any of our sessions or workshops by contacting our support team for assistance."
    ],
    [
        "question" => "What should I bring to an in-person retreat?",
        "answer" => "You will receive a detailed checklist after registering, but typically you’ll need comfortable clothing, a yoga mat, and personal essentials."
    ],
    [
        "question" => "Can I combine multiple services in one package?",
        "answer" => "Yes, we offer customizable packages that allow you to combine multiple services. Contact our team for more details."
    ],
    [
        "question" => "Are there any prerequisites for the courses?",
        "answer" => "No, there are no prerequisites. Anyone with an open mind and willingness to learn can join."
    ],
    [
        "question" => "How do I know which service is right for me?",
        "answer" => "We offer free consultations to help you determine the best service based on your needs and goals."
    ]
];

?>

<div class="flex flex-col gap-10 md:px-[5%] px-5 py-10">
    <?php
    foreach ($faqs as $x) { ?>

        <section
            class="flex flex-col gap-x-10 gap-y-5 bg-white w-full shadow-xl border-[1px] border-gray-200 rounded-lg duration-500 outline-none focus-within:outline-[2px]  animatedDropdown"
            tabindex="0" onclick="showCard(this)">
            <div class="flex justify-between items-center p-5 text-blue-500 text-2xl cursor-pointer">
                <span class="font-semibold">
                    <?php echo $x['question']; ?>
                </span>
                <span class="font-semibold pl-5 text-end ">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div>

            <p class="px-5 pb-5 hidden">
                <?php echo $x['answer']; ?>
            </p>
        </section>



    <?php }
    ?>
</div>
<!-- questions answers  -->