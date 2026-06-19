<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Membership;

class MembershipSeeder extends Seeder
{
    public function run(): void
    {
        $memberships = [
            [
                'type' => 'student',
                'name' => 'Student Membership',
                'description' => 'For undergraduate and TVET students in relevant forensic science disciplines',
                'price' => 1500.00,
                'duration_days' => 365,
                'features' => json_encode([
                    'Access to student-exclusive resources',
                    'Discounted training courses and workshops',
                    'Mentorship programs and lab access',
                    'Student community events and networking',
                    'Quarterly student newsletter',
                    'Career guidance and internship opportunities'
                ])
            ],
            [
                'type' => 'affiliate',
                'name' => 'Affiliate Membership',
                'description' => 'For professionals moving toward full membership or advisory roles',
                'price' => 8000.00,
                'duration_days' => 365,
                'features' => json_encode([
                    'Access to professional network events',
                    'Industry briefings and updates',
                    'Learning materials and resources',
                    'Participation in affiliate-only forums',
                    'Discounted conference rates',
                    'Monthly industry insights newsletter'
                ])
            ],
            [
                'type' => 'professional',
                'name' => 'Professional Membership',
                'description' => 'For practitioners with minimum 3 years of relevant forensic science experience',
                'price' => 5000.00,
                'duration_days' => 365,
                'features' => json_encode([
                    'Listing in professional member directory',
                    'Participation in standards working groups',
                    'Preferential rates for all SOFSREA events',
                    'Access to research publications',
                    'Continuing Professional Development (CPD) tracking',
                    'Professional liability insurance information',
                    'Voting rights in association matters'
                ])
            ],
            [
                'type' => 'fellow',
                'name' => 'Fellow Membership',
                'description' => 'For established members with outstanding contributions to forensic sciences',
                'price' => 15000.00,
                'duration_days' => 730, // 2 years
                'features' => json_encode([
                    'Recognition as a Fellow of SOFSREA',
                    'Leadership roles in program governance',
                    'Speaking opportunities at major events',
                    'Access to fellow-only advisory boards',
                    'Featured profile in SOFSREA publications',
                    'Mentor recognition and awards eligibility',
                    'All benefits of Professional membership'
                ])
            ],
            [
                'type' => 'lifetime',
                'name' => 'Lifetime Membership',
                'description' => 'For distinguished members seeking permanent affiliation with SOFSREA',
                'price' => 50000.00,
                'duration_days' => 36500, // Approximately 100 years
                'features' => json_encode([
                    'Lifetime membership with no renewal fees',
                    'Permanent listing in distinguished members directory',
                    'Complimentary attendance to all SOFSREA events',
                    'VIP status at conferences and gatherings',
                    'Founders Circle recognition',
                    'Legacy profile on SOFSREA website',
                    'All benefits of Fellow membership',
                    'Digital lifetime membership badge and certificate'
                ])
            ],
            [
                'type' => 'corporate',
                'name' => 'Corporate Membership',
                'description' => 'For organizations aligned with SOFSREA\'s mandate and objectives',
                'price' => 30000.00,
                'duration_days' => 365,
                'features' => json_encode([
                    'Staff training discounts (up to 5 employees)',
                    'Joint events and industry briefings',
                    'Enhanced visibility on SOFSREA platforms',
                    'Collaboration opportunities on research projects',
                    'Corporate logo display at events',
                    'Quarterly corporate newsletter',
                    'Access to corporate member networking events',
                    'Corporate social responsibility recognition'
                ])
            ]
        ];

        foreach ($memberships as $membership) {
            // Check if membership type already exists
            $existing = Membership::where('type', $membership['type'])->first();
            
            if ($existing) {
                // Remove any fields that don't exist in the database
                $updateData = array_intersect_key($membership, array_flip(['name', 'description', 'price', 'duration_days', 'features']));
                $existing->update($updateData);
                $this->command->info("Updated membership: {$membership['name']}");
            } else {
                // Create new membership
                Membership::create($membership);
                $this->command->info("Created membership: {$membership['name']}");
            }
        }

        $this->command->info('✓ Memberships seeded successfully!');
        $this->command->info('Total memberships: ' . Membership::count());
    }
}