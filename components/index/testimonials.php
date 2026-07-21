<!-- testimonial  testimonial  testimonial  testimonial  testimonial  -->





<?php
$testimonial = [
    [
        "name" => "Amit Sharma",
        "message" => "Sreesphere's reiki sessions have been life-changing. I feel more peaceful and grounded.",
        "occupation" => "Software Engineer",
        "country" => "India",
    ],
    [
        "name" => "Olga Ivanova",
        "message" => "The meditation techniques were amazing. I felt calmer and more in tune with myself.",
        "occupation" => "Teacher",
        "country" => "Russia"
    ],
    [
        "name" => "Yuki Tanaka",
        "message" => "The chakra alignment session was a truly transformative experience.",
        "occupation" => "Graphic Designer",
        "country" => "Japan"
    ],
    [
        "name" => "Emily Johnson",
        "message" => "Sreesphere's healing sessions helped me find my inner peace.",
        "occupation" => "Marketing Executive",
        "country" => "USA"
    ],
    [
        "name" => "Li Wei",
        "message" => "The reiki healing brought balance to my mind and body. A unique experience!",
        "occupation" => "Entrepreneur",
        "country" => "China"
    ],
    [
        "name" => "Ahmed Mustafa",
        "message" => "Sreesphere’s meditation techniques helped me feel more connected with my spirituality.",
        "occupation" => "Engineer",
        "country" => "Egypt"
    ],
    [
        "name" => "Viktor Petrov",
        "message" => "After attending the theta healing workshop, I feel renewed and energized.",
        "occupation" => "Doctor",
        "country" => "Ukraine"
    ],
    [
        "name" => "Sneha Jain",
        "message" => "The chakra healing sessions helped me regain my focus and clarity.",
        "occupation" => "Graphic Designer",
        "country" => "India"
    ],
    [
        "name" => "Jessica Carter",
        "message" => "Sreesphere's techniques for stress relief are highly effective and refreshing.",
        "occupation" => "HR Manager",
        "country" => "USA"
    ],
    [
        "name" => "Chen Mei",
        "message" => "The reiki session brought me peace and tranquility.",
        "occupation" => "Yoga Instructor",
        "country" => "China"
    ],
    [
        "name" => "Kenta Nakamura",
        "message" => "The chakra healing workshop was deeply relaxing and enlightening.",
        "occupation" => "Photographer",
        "country" => "Japan"
    ],
    [
        "name" => "Sarah Collins",
        "message" => "I highly recommend Sreesphere for anyone seeking spiritual healing.",
        "occupation" => "Content Writer",
        "country" => "USA"
    ],
    [
        "name" => "Mohamed Rashid",
        "message" => "The healing techniques provided a great sense of balance and harmony.",
        "occupation" => "Architect",
        "country" => "Egypt"
    ],
    [
        "name" => "Natasha Romanenko",
        "message" => "The theta healing session helped me release years of built-up stress.",
        "occupation" => "Social Worker",
        "country" => "Ukraine"
    ],
    [
        "name" => "Arjun Malhotra",
        "message" => "The chakra healing workshop was enlightening and deeply relaxing.",
        "occupation" => "Engineer",
        "country" => "India"
    ],
    [
        "name" => "David Wilson",
        "message" => "The meditation practices have made me more mindful and calmer.",
        "occupation" => "Digital Marketer",
        "country" => "USA"
    ],
    [
        "name" => "Hana Sato",
        "message" => "Sreesphere’s reiki healing helped me regain emotional balance.",
        "occupation" => "Teacher",
        "country" => "Japan"
    ],
    [
        "name" => "Zhang Wei",
        "message" => "I experienced incredible energy shifts during the healing session.",
        "occupation" => "Businessman",
        "country" => "China"
    ],
    [
        "name" => "Aisha Khalid",
        "message" => "The meditation guidance provided by Sreesphere is top-notch.",
        "occupation" => "Psychologist",
        "country" => "Egypt"
    ],
    [
        "name" => "Anna Sergeeva",
        "message" => "The reiki healing experience was deeply spiritual and calming.",
        "occupation" => "Freelancer",
        "country" => "Russia"
    ],
    [
        "name" => "Ethan Scott",
        "message" => "Sreesphere has helped me rediscover peace and tranquility.",
        "occupation" => "Fitness Trainer",
        "country" => "USA"
    ],
    [
        "name" => "Ravi Patel",
        "message" => "The spiritual healing sessions at Sreesphere were truly life-changing.",
        "occupation" => "Artist",
        "country" => "India"
    ],
    [
        "name" => "Maria Ivanova",
        "message" => "The energy healing session was a beautiful experience.",
        "occupation" => "Dancer",
        "country" => "Russia"
    ],
    [
        "name" => "Noah Miller",
        "message" => "I feel more balanced and spiritually aligned thanks to Sreesphere.",
        "occupation" => "Chef",
        "country" => "USA"
    ],
    [
        "name" => "Yaroslav Kovalenko",
        "message" => "The theta healing session helped me heal deep emotional wounds.",
        "occupation" => "Journalist",
        "country" => "Ukraine"
    ]
];

?>

<div class="flex flex-col justify-end gap-2">

<section class="relative p-10 background-testimonial" style="--bg: url(../assets/images/globals/doodle-sre-sphere.jpg);">

    <div class="absolute top-0 left-0 bg-[rgba(255,255,255,.2)] w-full h-full z-[8] backdrop-blur-sm "></div>

    <div class="flex flex-col gap-5 justify-center">
        <span class="z-[99] heading-xl text-primary"> Testimonials </span>
    </div>
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <?php 
            foreach($testimonial as $x)
            { ?>
                <div class="swiper-slide h-[400px] px-10">
                    <div
                        class="shadow-xl bg-white flex flex-col justify-center items-center gap-5 px-5 py-7 rounded-md border-[1px] border-[transparent] h-[300px]">
                        
                        <q>
                           <?php echo $x['message']; ?>
                        </q>
                        <div class="flex flex-col">
                            <span class="font-semibold text-primary text-xl underline underline-offset-2">
                                - <?php echo $x['name']; ?>
                            </span>
                            <span class="flex-end text-sm text-gray-600">
                                <?php echo $x['occupation'] . " - " . $x['country']; ?>  
                            </span>

                        </div>
                    </div>
                </div>
            <?php }
            ?>

        </div>
        <div class="swiper-pagination"></div>
    </div>
    
    
</section>

<a href="https://www.google.com/search?client=ms-android-samsung-gs-rev1&sca_esv=1404aca3e3797dae&sxsrf=AHTn8zruri6OhqIU-Zzvsf_BmPncfWUztA%3A1741704212692&kgmid=%2Fg%2F11t9wgwghj&q=Sreesphere%20Soul%20Essence%20Energy%20by%20Rajneeta&shndl=30&source=sh%2Fx%2Floc%2Fact%2Fm4%2F2#ebo=0&mpd=~39458506013986570/customers/reviews" class="text-xl text-blue-500 ml-auto px-5"> Read Google Reviews </a>
</div>



<!-- testimonial  testimonial  testimonial  testimonial  testimonial  -->



