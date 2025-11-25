<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FAQ;

class BSCLFAQSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'What is Bangladesh Satellite Company Limited (BSCL)?',
                'answer' => 'Bangladesh Satellite Company Limited (BSCL) is a government organization that operates advanced satellite services to improve communication and technological infrastructure across Bangladesh and beyond. We provide VSAT internet, broadcasting, and satellite connectivity solutions.',
                'category' => 'about',
                'keywords' => ['BSCL', 'Bangladesh Satellite', 'about', 'company', 'organization']
            ],
            [
                'question' => 'What services does BSCL offer?',
                'answer' => 'BSCL offers multiple satellite services including: 1) VSAT internet and intranet services with "Pay As You Go" packages, 2) Dedicated bandwidth solutions, 3) Broadcasting services with MCPC system, 4) Television Rating Point (TRP) data services, and 5) Connectivity solutions for remote areas.',
                'category' => 'services',
                'keywords' => ['services', 'VSAT', 'internet', 'broadcasting', 'TRP', 'connectivity']
            ],
            [
                'question' => 'What is Pay As You Go package?',
                'answer' => 'Our Pay As You Go package offers flexible VSAT internet and intranet services where you only pay for what you use. This is ideal for customers who need occasional or variable internet usage without fixed monthly commitments.',
                'category' => 'packages',
                'keywords' => ['pay as you go', 'VSAT', 'internet', 'flexible', 'package']
            ],
            [
                'question' => 'What is dedicated bandwidth service?',
                'answer' => 'Our dedicated bandwidth service provides VSAT internet and intranet with guaranteed, exclusive bandwidth allocation. This ensures consistent speeds and reliable connectivity for businesses and organizations with high data requirements.',
                'category' => 'services',
                'keywords' => ['dedicated bandwidth', 'VSAT', 'internet', 'guaranteed', 'business']
            ],
            [
                'question' => 'What broadcasting services do you provide?',
                'answer' => 'BSCL provides broadcasting services using MCPC (Multiple Channel Per Carrier) system. This allows multiple broadcast channels to share satellite capacity efficiently, making it cost-effective for broadcasters.',
                'category' => 'broadcasting',
                'keywords' => ['broadcasting', 'MCPC', 'channels', 'satellite', 'broadcasters']
            ],
            [
                'question' => 'What is TRP data service?',
                'answer' => 'Television Rating Point (TRP) data service provides audience measurement and viewership statistics for television channels. This helps broadcasters understand their audience reach and program popularity.',
                'category' => 'services',
                'keywords' => ['TRP', 'television rating', 'viewership', 'statistics', 'audience']
            ],
            [
                'question' => 'How can I contact BSCL?',
                'answer' => 'You can contact BSCL through the following ways: 1) Emergency helplines: 999 and 333, 2) Visit our website at bscl.gov.bd, 3) Follow us on social media: Facebook and LinkedIn, 4) Visit our head office in Dhaka. For specific service inquiries, please use our online contact forms.',
                'category' => 'contact',
                'keywords' => ['contact', 'helpline', '999', '333', 'website', 'office', 'social media']
            ],
            [
                'question' => 'What is Bangladesh Satellite-1 (BS-1)?',
                'answer' => 'Bangladesh Satellite-1 (BS-1) is Bangladesh\'s first satellite that provides connectivity services. BSCL uses BS-1 to offer various satellite services including internet connectivity to remote areas and international connectivity solutions.',
                'category' => 'technology',
                'keywords' => ['BS-1', 'Bangladesh Satellite-1', 'satellite', 'connectivity', 'remote areas']
            ],
            [
                'question' => 'Does BSCL provide international services?',
                'answer' => 'Yes, BSCL provides international connectivity services. We have explored partnerships for providing connectivity to remote areas of other countries like Indonesia through Bangladesh Satellite-1 (BS-1).',
                'category' => 'services',
                'keywords' => ['international', 'connectivity', 'Indonesia', 'BS-1', 'remote areas']
            ],
            [
                'question' => 'What is BSCL\'s vision and mission?',
                'answer' => 'BSCL\'s vision is "Empowering Connectivity, Shaping the Future" through advanced satellite networks and services. Our mission is to provide reliable, innovative satellite solutions for communication and technological advancement across Bangladesh and beyond.',
                'category' => 'about',
                'keywords' => ['vision', 'mission', 'empowering connectivity', 'satellite networks', 'innovation']
            ],
            [
                'question' => 'How does BSCL support remote connectivity?',
                'answer' => 'BSCL specializes in bringing uninterrupted, reliable satellite services to remote and underserved areas. Through our satellite infrastructure, we provide internet connectivity where traditional terrestrial networks are not available or feasible.',
                'category' => 'services',
                'keywords' => ['remote connectivity', 'satellite services', 'underserved areas', 'internet']
            ],
            [
                'question' => 'What partnerships does BSCL have?',
                'answer' => 'BSCL has established various partnerships including discussions with international companies like Starlink for satellite internet services. We also work with broadcast service clients and government organizations to expand our service offerings.',
                'category' => 'partnerships',
                'keywords' => ['partnerships', 'Starlink', 'broadcast clients', 'international', 'collaboration']
            ],
            [
                'question' => 'How can I get BSCL services?',
                'answer' => 'To get BSCL services: 1) Visit our website bscl.gov.bd, 2) Contact our helplines 999 or 333, 3) Visit our head office, 4) Fill out service inquiry forms online, 5) Contact our business development team for customized solutions.',
                'category' => 'services',
                'keywords' => ['get services', 'apply', 'inquiry', 'helpline', 'business development']
            ],
            [
                'question' => 'What coverage areas does BSCL serve?',
                'answer' => 'BSCL serves coverage areas across Bangladesh and has expanding international reach. Our satellite services can cover remote areas within Bangladesh and we are exploring coverage for neighboring countries and regions.',
                'category' => 'coverage',
                'keywords' => ['coverage', 'Bangladesh', 'remote areas', 'international', 'regions']
            ],
            [
                'question' => 'What are BSCL\'s office hours?',
                'answer' => 'For specific office hours and business operations, please contact us through our helplines 999 or 333, or visit our website bscl.gov.bd. Our emergency helplines are available for urgent connectivity issues.',
                'category' => 'contact',
                'keywords' => ['office hours', 'business hours', 'helpline', 'emergency', 'contact']
            ]
        ];

        foreach ($faqs as $faqData) {
            FAQ::create($faqData);
        }
    }
}
