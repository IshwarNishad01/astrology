<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Categories
        $categories = [
            [
                'name'        => 'Vastu Shastra',
                'slug'        => 'vastu-shastra',
                'description' => 'Harmonizing residential and commercial spaces with Vedic architectural principles.',
                'status'      => true,
            ],
            [
                'name'        => 'Kundali & Astrology',
                'slug'        => 'kundali-astrology',
                'description' => 'Planetary movements, birth chart interpretations, and astrological transits.',
                'status'      => true,
            ],
            [
                'name'        => 'Gemstones & Crystals',
                'slug'        => 'gemstones-crystals',
                'description' => 'Vedic gemstone recommendations, energies, and wearing rules.',
                'status'      => true,
            ],
            [
                'name'        => 'Numerology',
                'slug'        => 'numerology',
                'description' => 'Decoding destiny, life path numbers, and cosmic vibrations.',
                'status'      => true,
            ],
            [
                'name'        => 'Daily Horoscope & Tarot',
                'slug'        => 'daily-horoscope-tarot',
                'description' => 'Spiritual insights, daily planetary predictions, and intuitive tarot guidance.',
                'status'      => true,
            ],
        ];

        $catMap = [];
        foreach ($categories as $catData) {
            $cat = BlogCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );
            $catMap[$catData['slug']] = $cat->id;
        }

        // 2. Seed High-Quality Astrology Blogs
        $blogs = [
            [
                'category_slug'     => 'vastu-shastra',
                'title'             => 'The Power of North-East Direction (Ishanya) in Home Vastu',
                'slug'              => 'power-of-north-east-direction-in-home-vastu',
                'short_description' => 'Discover why the Ishanya corner is revered as the spiritual center of any dwelling and how to keep it balanced for boundless prosperity.',
                'author'            => 'Astro Advisor',
                'status'            => true,
                'content'           => '<p>In Vedic Vastu Shastra, the <strong>North-East direction</strong>, widely known as <em>Ishanya Kona</em>, is considered the purest, most spiritually energized zone of any house or workplace. Governed by Lord Shiva and the planetary influence of Jupiter (Guru), this sacred direction acts as the cosmic portal through which divine positive energy enters your living space.</p>
                
                <h3>Key Characteristics of the Ishanya Corner</h3>
                <p>Because the Ishanya corner directly influences your mental clarity, intuition, spiritual growth, and financial wisdom, maintaining strict cleanliness and proper energy flow here is non-negotiable.</p>
                <ul>
                    <li><strong>Ideal Elements:</strong> Water element (Jal Tattva) rules this direction. Having a small indoor fountain, water pot, or clean water vessel attracts harmonious vibrations.</li>
                    <li><strong>Best Uses:</strong> Meditation room, Puja altar (Mandir), open courtyard, or peaceful study area.</li>
                    <li><strong>Weight Guidelines:</strong> This corner should always remain light and open. Heavy wardrobes, overhead water tanks, or dark clutter restrict positive vibrations.</li>
                </ul>

                <h3>Major Vastu Doshas to Avoid in North-East</h3>
                <p>Constructing a toilet, septic tank, staircase, or kitchen in the North-East is regarded as a severe Vastu defect. Such placement can lead to chronic mental anxiety, financial hurdles, and family discord. If demolition is impossible, using copper directional energy helixes, camphor diffusers, and raw sea salt bowls can significantly neutralize negative radiation.</p>

                <blockquote>"A clean, clutter-free North-East invites divine clarity and uninterrupted prosperity into every aspect of life."</blockquote>

                <p>Taking a few deliberate steps to declutter this corner today can unlock profound peace and abundance for your entire household.</p>',
            ],
            [
                'category_slug'     => 'kundali-astrology',
                'title'             => 'Understanding Rahu and Ketu: The Karmic Axis of Destiny',
                'slug'              => 'understanding-rahu-and-ketu-karmic-axis-of-destiny',
                'short_description' => 'Unravel the mysteries of the shadow planets Rahu and Ketu and understand how their 18-year transit cycle shapes your life transitions.',
                'author'            => 'Acharya Vikram',
                'status'            => true,
                'content'           => '<p>Unlike the physical planets such as Mars, Saturn, or Jupiter, <strong>Rahu and Ketu</strong> are astronomical points—the intersection points where the Moon’s orbit crosses the ecliptic. Despite having no physical body, their astrological gravity is so potent that they are called <em>Chhaya Grahas</em> (Shadow Planets).</p>

                <h3>The Duality of Desire and Detachment</h3>
                <p>In Vedic Astrology, Rahu represents our unfulfilled worldly desires, future ambition, foreign connections, obsession, and rapid unconventional growth. In contrast, Ketu symbolizes past-life karmic mastery, detachment, spirituality, liberation (Moksha), and sudden transformations.</p>
                <ul>
                    <li><strong>Rahu’s Realm:</strong> Digital technology, international travels, politics, innovation, and intense materialism.</li>
                    <li><strong>Ketu’s Realm:</strong> Meditation, occult sciences, holistic healing, renunciation, and deep philosophical contemplation.</li>
                </ul>

                <h3>Effective Vedic Remedies for Rahu & Ketu Afflictions</h3>
                <p>When placed adversely in a horoscope, Rahu can generate illusory anxieties and erratic decisions, while Ketu may cause detachment and confusion. Classical remedial measures include:</p>
                <ul>
                    <li>Feeding black dogs and stray birds regularly.</li>
                    <li>Chanting the <em>Maha Mrityunjaya Mantra</em> or the <em>Rahu Beej Mantra</em> on Wednesday and Saturday evenings.</li>
                    <li>Worshiping Lord Ganesha (for Ketu pacification) and Goddess Durga (for Rahu balance).</li>
                </ul>',
            ],
            [
                'category_slug'     => 'gemstones-crystals',
                'title'             => 'How to Choose the Right Gemstone for Your Zodiac Ascendant',
                'slug'              => 'how-to-choose-right-gemstone-for-your-zodiac-ascendant',
                'short_description' => 'Wearing the right Vedic gemstone can amplify weak benefic planets. Learn the essential dos and don’ts before wearing Blue Sapphire, Ruby, or Emerald.',
                'author'            => 'Ratna Specialist',
                'status'            => true,
                'content'           => '<p>Natural Vedic gemstones (<em>Navratnas</em>) act as cosmic antennae, absorbing and transmitting specific planetary rays directly into your energetic aura. However, wearing a gemstone without proper horoscope evaluation can lead to counterproductive results.</p>

                <h3>Rule of Thumb: Ascendant (Lagna) vs Moon Sign</h3>
                <p>One of the most frequent mistakes people make is choosing gemstones based on their Western sun sign or Indian moon sign. Vedic astrology strictly dictates that gemstones should be prescribed based on your <strong>Ascendant (Lagna)</strong> and the auspicious functional benefic planets (lords of 1st, 5th, and 9th houses).</p>

                <h3>Key Gemstone Principles:</h3>
                <ul>
                    <li><strong>Ruby (Manikya):</strong> Ruled by the Sun. Bestows leadership, vitality, and authority. Excellent for Aries, Leo, and Sagittarius ascendants.</li>
                    <li><strong>Yellow Sapphire (Pukhraj):</strong> Ruled by Jupiter. Attracts wisdom, spiritual grace, and marital bliss. Best for Sagittarius, Pisces, and Cancer.</li>
                    <li><strong>Emerald (Panna):</strong> Ruled by Mercury. Enhances analytical thinking, speech, and commercial success. Highly beneficial for Gemini, Virgo, and Taurus.</li>
                    <li><strong>Blue Sapphire (Neelam):</strong> Ruled by Saturn. Highly sensitive and quick-acting. Requires a mandatory 3-day trial period before continuous wearing.</li>
                </ul>

                <h3>Purification and Consecration (Prana Pratishtha)</h3>
                <p>A gemstone must always be unheated, untreated, and energized on its designated planetary day during the auspicious hora using raw cow milk, Ganga jal, and Vedic planetary mantras.</p>',
            ],
            [
                'category_slug'     => 'numerology',
                'title'             => 'Life Path Number: Calculating Your Core Cosmic Vibration',
                'slug'              => 'life-path-number-calculating-your-core-cosmic-vibration',
                'short_description' => 'Calculate your single-digit Life Path Number and uncover your inherent soul mission, compatible relationships, and career success code.',
                'author'            => 'Numerology Master',
                'status'            => true,
                'content'           => '<p>Numerology is the ancient study of the spiritual vibrations embedded within numbers. Among all numerological coordinates, your <strong>Life Path Number</strong> is the most critical: it outlines the overarching blueprint of your lifetime opportunities, lessons, and purpose.</p>

                <h3>How to Calculate Your Life Path Number</h3>
                <p>Simply sum each unit of your complete date of birth until you reduce it down to a single digit (from 1 to 9), or a master number (11, 22, 33).</p>
                <p><em>Example: Date of Birth: 14th July 1992 (14/07/1992)</em></p>
                <ul>
                    <li>Day: 1 + 4 = <strong>5</strong></li>
                    <li>Month: 0 + 7 = <strong>7</strong></li>
                    <li>Year: 1 + 9 + 9 + 2 = 21 &rarr; 2 + 1 = <strong>3</strong></li>
                    <li>Total: 5 + 7 + 3 = 15 &rarr; 1 + 5 = <strong>6</strong></li>
                    <li><strong>Life Path Number = 6 (The Nurturer & Harmonizer)</strong></li>
                </ul>

                <h3>Brief Overview of Life Path Archetypes:</h3>
                <ul>
                    <li><strong>Number 1:</strong> The Pioneer, Leader, and Independent Trailblazer.</li>
                    <li><strong>Number 2:</strong> The Diplomat, Intuitive Partner, and Peacemaker.</li>
                    <li><strong>Number 3:</strong> The Creative Communicator, Artist, and Optimist.</li>
                    <li><strong>Number 4:</strong> The Builder, Disciplined Strategist, and Pillar of Stability.</li>
                    <li><strong>Number 5:</strong> The Adventurer, Visionary, and Free Spirit.</li>
                    <li><strong>Number 6:</strong> The Healer, Responsible Guardian, and Family Anchor.</li>
                    <li><strong>Number 7:</strong> The Spiritual Seeker, Analyst, and Mystic Philosopher.</li>
                    <li><strong>Number 8:</strong> The Achiever, Executive, and Material Manifestor.</li>
                    <li><strong>Number 9:</strong> The Universal Humanitarian and Philanthropist.</li>
                </ul>',
            ],
            [
                'category_slug'     => 'vastu-shastra',
                'title'             => '5 Simple Vastu Remedies to Boost Wealth and Financial Stability',
                'slug'              => 'five-simple-vastu-remedies-to-boost-wealth-stability',
                'short_description' => 'Practical spatial adjustments for your home locker, main door, and kitchen to welcome Goddess Lakshmi and dissolve cash flow bottlenecks.',
                'author'            => 'Astro Advisor',
                'status'            => true,
                'content'           => '<p>In today’s fast-paced world, many families face unpredictable financial swings despite hard work. Often, subtle energy imbalances in the home environment quietly drain wealth. By aligning your residence with the cosmic flow of <em>Lord Kubera</em> and <em>Goddess Lakshmi</em>, you can establish lasting prosperity.</p>

                <h3>1. Master the North (Kuber) Direction</h3>
                <p>The North direction governs wealth and career growth. Never keep broken electronics, heavy dump yards, or dark storage in the North. Place a green plant (such as a jade plant or money plant in a green pot) in the North to stimulate incoming cash flow.</p>

                <h3>2. Cash Safe and Locker Alignment</h3>
                <p>Always place your cash locker or valuables safe against the Southern wall, facing North. When you open the locker, the door should swing towards the North direction, welcoming Lord Kubera’s blessing.</p>

                <h3>3. The Main Entrance Threshold</h3>
                <p>The main door is the mouth of energy (<em>Prana Mukha</em>). Keep it exceptionally well-lit, free from shoes/slippers clutter, and adorn the threshold with a Swastik symbol or brass Om symbol.</p>

                <h3>4. Kitchen Fire & Water Balance</h3>
                <p>The kitchen represents health and sustained sustenance. Ensure the cooking stove (Fire element) and the washing sink (Water element) are not immediately adjacent, as conflicting elemental energies create unnecessary household expenditures.</p>

                <h3>5. Remove Stagnant Water & Leaking Faucets</h3>
                <p>Vastu clearly warns that leaking taps and dripping faucets directly symbolize continuous financial drain. Repair any leaky plumbing fixtures without delay.</p>',
            ],
            [
                'category_slug'     => 'kundali-astrology',
                'title'             => 'Saturn’s Sade Sati: Myths vs Reality and Spiritual Remedies',
                'slug'              => 'saturns-sade-sati-myths-vs-reality-spiritual-remedies',
                'short_description' => 'Is Shani’s Sade Sati truly a period of hardship? Understand Lord Saturn’s transformative discipline and the most effective spiritual remedies.',
                'author'            => 'Acharya Vikram',
                'status'            => true,
                'content'           => '<p>Mention the term <strong>Sade Sati</strong> (the 7.5-year transit of Saturn over your natal Moon sign), and many people feel immediate fear. However, in classical Jyotish, Saturn (<em>Shani Dev</em>) is not an enemy—he is the divine judge (<em>Nyayadhikari</em>) who rewards hard work, humility, and truth.</p>

                <h3>The Three Phases of Sade Sati</h3>
                <p>Sade Sati is divided into three distinct phases of approximately 2.5 years each:</p>
                <ul>
                    <li><strong>First Phase (Rising):</strong> Saturn transits the 12th house from the natal Moon. Tests financial budgeting, travels, and subconscious patterns.</li>
                    <li><strong>Second Phase (Peak):</strong> Saturn transits the Moon sign itself. Focuses heavily on mental resilience, personal relationships, and health discipline.</li>
                    <li><strong>Third Phase (Setting):</strong> Saturn transits the 2nd house from the Moon. Resolves family obligations, solidifies enduring career foundations, and brings practical maturity.</li>
                </ul>

                <h3>Transformative Benefits of Saturn</h3>
                <p>Far from merely creating obstacles, Sade Sati strips away illusions, teaches unconditional patience, cuts away fake companions, and lays the groundwork for legendary long-term triumphs. Many global leaders and entrepreneurs achieved their greatest breakthroughs during or right after Sade Sati.</p>

                <h3>Authentic Saturday Remedies</h3>
                <ul>
                    <li>Recite the <em>Hanuman Chalisa</em> with devotion every Tuesday and Saturday evening.</li>
                    <li>Light a mustard oil lamp (Diya) beneath a Peepal tree on Saturday evenings.</li>
                    <li>Show respect and provide charitable meals to laborers, elders, and physically challenged individuals.</li>
                </ul>',
            ],
        ];

        foreach ($blogs as $blogData) {
            $catId = $catMap[$blogData['category_slug']] ?? null;

            Blog::updateOrCreate(
                ['slug' => $blogData['slug']],
                [
                    'category_id'       => $catId,
                    'title'             => $blogData['title'],
                    'slug'              => $blogData['slug'],
                    'short_description' => $blogData['short_description'],
                    'content'           => $blogData['content'],
                    'author'            => $blogData['author'],
                    'status'            => $blogData['status'],
                    'image'             => null, // User can upload image from admin
                ]
            );
        }
    }
}

