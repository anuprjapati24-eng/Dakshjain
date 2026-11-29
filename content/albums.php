<?php
/**
 * Photo albums: meetings with dignitaries (meetings-dignitaries.php) and
 * social-initiative events (social-initiatives.php). Each album has its own
 * gallery page, gallery.php?album=<slug>. Add verified details only; omit a
 * field rather than guess it. Each record:
 *
 *   'slug'         required; lowercase-hyphenated, unique
 *   'group'        required; 'meetings' or 'social'
 *   'category'     meetings only; a key of $meeting_categories in meetings-dignitaries.php
 *                  (president, vice-president, prime-minister, ministers)
 *   'subcategory'  ministers only; a key of its 'groups' (union-ministers,
 *                  cabinet-ministers, state-ministers, officials, eminent)
 *   'title'        required; the dignitary's name or the event's title
 *   'designation'  dignitary's designation (meetings)
 *   'summary'      short description
 *   'date'         as it should be displayed
 *   'venue'
 *   'portrait'     optional official portrait: a .jpg under assets/images/albums/
 *                  (a monogram is shown without one)
 *   'note'         optional remark shown on the gallery page
 *   'links'        optional list of ['text', 'label', 'url' (https only)]: a short
 *                  paragraph with a link, e.g. to a social-media post
 *   'photos'       list of photographs, in display order. Each:
 *                    'src'      path without the size suffix; the folder holds
 *                               <src>-600.jpg (thumbnail) and <src>-1600.jpg (full size)
 *                    'alt'      description of the photograph
 *                    'caption'  optional; shown under the photograph and in the viewer
 *                    'document' optional; true for a press clipping: listed under
 *                               Press Reports after the photographs and shown whole, not cropped
 *                  An album without photos shows a placeholder until they are added.
 *
 * Adding photographs: resize the original to 1600 px and 600 px on the longest
 * side (see README, "Albums") and add an entry to 'photos'.
 */

return [
    // ---------------------------------------------------------------- Meetings
    [
        'slug'        => 'president-droupadi-murmu',
        'group'       => 'meetings',
        'category'    => 'president',
        'title'       => 'Smt. Droupadi Murmu',
        'designation' => 'Hon’ble President of India',
        'summary'     => 'Daksh Jain’s meeting with the Hon’ble President of India.',
        'photos'      => [
            // Source: President/WhatsApp Image 2026-11-16 at 12.23.45 PM.jpeg
            [
                'src' => 'assets/images/albums/president-droupadi-murmu/president-droupadi-murmu-1',
                'alt' => 'Daksh Jain standing with President Droupadi Murmu and a guest holding a framed painting, beside the national flag',
            ],
        ],
    ],
    [
        'slug'        => 'vice-president-m-venkaiah-naidu',
        'group'       => 'meetings',
        'category'    => 'vice-president',
        'title'       => 'Shri M. Venkaiah Naidu',
        'designation' => 'Hon’ble Former Vice President of India',
        'summary'     => 'Daksh Jain’s meetings with Shri M. Venkaiah Naidu, Hon’ble Former Vice President of India.',
        'photos'      => [
            // Sources: President/WhatsApp Image 2026-11-16 at 12.15.34 PM.jpeg and 12.15.43 PM.jpeg (identified by the site owner)
            [
                'src' => 'assets/images/albums/vice-president-m-venkaiah-naidu/vice-president-m-venkaiah-naidu-1',
                'alt' => 'Meeting with Shri M. Venkaiah Naidu in his office, standing beside his desk',
            ],
            [
                'src' => 'assets/images/albums/vice-president-m-venkaiah-naidu/vice-president-m-venkaiah-naidu-2',
                'alt' => 'Guests greeting Shri M. Venkaiah Naidu at a reception in a pillared hall',
            ],
        ],
    ],
    [
        'slug'        => 'vice-president-jagdeep-dhankhar',
        'group'       => 'meetings',
        'category'    => 'vice-president',
        'title'       => 'Shri Jagdeep Dhankhar',
        'designation' => 'Hon’ble Former Vice President of India',
        'summary'     => 'Daksh Jain’s meeting with Shri Jagdeep Dhankhar, Hon’ble Former Vice President of India.',
        'photos'      => [
            // Source: President/WhatsApp Image 2026-11-16 at 12.16.55 PM.jpeg (identified by the site owner)
            [
                'src' => 'assets/images/albums/vice-president-jagdeep-dhankhar/vice-president-jagdeep-dhankhar-1',
                'alt' => 'Meeting with Shri Jagdeep Dhankhar in his office, seated between two national flags, with two guests on the sofa',
            ],
        ],
    ],
    [
        'slug'        => 'vice-president-c-p-radhakrishnan',
        'group'       => 'meetings',
        'category'    => 'vice-president',
        'title'       => 'Shri C. P. Radhakrishnan',
        'designation' => 'Hon’ble Vice President of India',
        'photos'      => [],
    ],
    [
        'slug'        => 'prime-minister-narendra-modi',
        'group'       => 'meetings',
        'category'    => 'prime-minister',
        'title'       => 'Shri Narendra Modi',
        'designation' => 'Hon’ble Prime Minister of India',
        'photos'      => [],
    ],

    // ------------------------------------------------------- Social initiatives
    [
        'slug'    => 'arogya-health-mela',
        'group'   => 'social',
        'title'   => 'Free Arogya Health Mela',
        'summary' => 'A free health check-up and wellness camp organised by Jain Arogya Naturocare Welfare Society (JANWS) on the occasion of the birthday of the Hon’ble Prime Minister, Shri Narendra Modi. The camp offered health screenings, including eye, sugar, cholesterol and haemoglobin tests, alongside a yoga session and a blood donation camp.',
        'date'    => 'September 2026',
        'venue'   => 'Jodhpur Officers’ Hostel, India Gate Circle, New Delhi',
        'photos'  => [
            // Sources: Arogye health mela/WhatsApp Image 2026-11-15 at 7.03.0x PM*.jpeg
            // (two files in that folder were exact copies and are included once).
            ['src' => 'assets/images/albums/arogya-health-mela/arogya-health-mela-1', 'alt' => 'Organisers holding a certificate in front of the Arogya Health Mela banner'],
            ['src' => 'assets/images/albums/arogya-health-mela/arogya-health-mela-2', 'alt' => 'Health check-up desks in a conference hall beneath the Arogya Health Mela banner'],
            ['src' => 'assets/images/albums/arogya-health-mela/arogya-health-mela-3', 'alt' => 'Camp team seated at the registration table with laptops, volunteers standing behind'],
            ['src' => 'assets/images/albums/arogya-health-mela/arogya-health-mela-4', 'alt' => 'Doctors in white coats attending to visitors at the conference table'],
            ['src' => 'assets/images/albums/arogya-health-mela/arogya-health-mela-5', 'alt' => 'A doctor examining a visitor at the camp’s consultation table'],
            ['src' => 'assets/images/albums/arogya-health-mela/arogya-health-mela-6', 'alt' => 'Organisers and doctors standing together in front of the Arogya Health Mela banner'],
        ],
    ],
    [
        'slug'    => 'goa-airport-committee',
        'group'   => 'social',
        'title'   => 'Airport Advisory Committee — Goa Airport',
        'summary' => 'The Airports Authority of India, Ministry of Civil Aviation, nominated Daksh Jain as a member of the Airport Advisory Committee and gave him charge of Goa Airport, as reported in Dainik Uday Vani.',
        'venue'   => 'Goa Airport',
        'links'   => [
            [
                'text'  => 'Daksh Jain shared an update on attending the Airport Advisory Committee meeting of the Ministry of Civil Aviation at Goa International Airport on 22 September 2022.',
                'label' => 'View the post on Facebook',
                'url'   => 'https://www.facebook.com/share/1EwgnPhezi/',
            ],
        ],
        'photos'  => [
            // Meeting photographs, in the order of the Facebook post linked above
            // (sources: ../Goa Airport/facebook-post/fb-photo-1.jpg to fb-photo-5.jpg;
            // Facebook's 590 px copies, so the -600 and -1600 files are the same image).
            ['src' => 'assets/images/albums/goa-airport-committee/goa-airport-committee-5', 'alt' => 'Daksh Jain seated at the committee table behind his name plate during the Airport Advisory Committee meeting'],
            ['src' => 'assets/images/albums/goa-airport-committee/goa-airport-committee-6', 'alt' => 'Daksh Jain standing with three guests in an office at the meeting'],
            ['src' => 'assets/images/albums/goa-airport-committee/goa-airport-committee-7', 'alt' => 'Airport Advisory Committee members seated around the conference tables, with a presentation on the screen'],
            ['src' => 'assets/images/albums/goa-airport-committee/goa-airport-committee-8', 'alt' => 'The committee room at the close of the meeting, with a “Thank You” slide on the screens'],
            ['src' => 'assets/images/albums/goa-airport-committee/goa-airport-committee-9', 'alt' => 'Daksh Jain speaking at the Airport Advisory Committee meeting, seated among members at the conference table'],
            // Source: Arogye health mela/WhatsApp Image 2026-11-15 at 7.12.18 PM.jpeg
            [
                'src'     => 'assets/images/albums/goa-airport-committee/goa-airport-committee-1',
                'alt'     => 'Dainik Uday Vani clipping in Hindi with a photograph of Daksh Jain, headlined “Daksh Jain nominated member in the Ministry of Civil Aviation”',
                'document' => true,
                'caption' => 'Press report, Dainik Uday Vani: nomination to the Airport Advisory Committee with charge of Goa Airport',
            ],
            // Sources: ../Goa Airport/press-1.webp to press-3.webp, in the order supplied
            [
                'src'     => 'assets/images/albums/goa-airport-committee/goa-airport-committee-2',
                'alt'     => 'Hindi newspaper page headlined “Daksh Jain nominated member in the Ministry of Civil Aviation”, with photographs and a report on the Goa International Airport Advisory Committee meeting',
                'document' => true,
                'caption' => 'Press report: nomination to the Airport Advisory Committee and the Goa International Airport Advisory Committee meeting',
            ],
            [
                'src'     => 'assets/images/albums/goa-airport-committee/goa-airport-committee-3',
                'alt'     => 'Rashtriya Sahara clipping in Hindi with a portrait of Daksh Jain, headlined “Daksh Jain nominated member in the Ministry of Civil Aviation”',
                'document' => true,
                'caption' => 'Press report, Rashtriya Sahara (New Delhi): nomination to the Airport Advisory Committee with charge of Goa Airport',
            ],
            [
                'src'     => 'assets/images/albums/goa-airport-committee/goa-airport-committee-4',
                'alt'     => 'Praja Hitaishi Samachar clipping in Hindi dated 22 September 2022, headlined “Daksh Jain gave important suggestions at the Goa International Airport Advisory Committee meeting”',
                'document' => true,
                'caption' => 'Press report, Praja Hitaishi Samachar, 22 September 2022: suggestions at the Goa International Airport Advisory Committee meeting',
            ],
        ],
    ],
];
