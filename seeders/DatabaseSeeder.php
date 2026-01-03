<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Menu;
use App\Models\Service;
use App\Models\Notification;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create menu items
        $menus = [
            ['label' => 'Home', 'url' => '/', 'type' => 'link', 'order' => 1],
            ['label' => 'About', 'url' => '/about', 'type' => 'link', 'order' => 2],
            ['label' => 'Services', 'url' => '#', 'type' => 'dropdown', 'order' => 3],
            ['label' => 'Contact', 'url' => '/contact', 'type' => 'link', 'order' => 5],
        ];

        foreach ($menus as $menu) {
            $menuItem = Menu::create($menu);
            
            if ($menu['label'] === 'Services') {
                // Legal Services submenu
                $legalServices = Menu::create([
                    'label' => 'Legal Services',
                    'url' => '#',
                    'type' => 'dropdown',
                    'parent_id' => $menuItem->id,
                    'order' => 1,
                ]);
                
                Menu::create(['label' => 'Corporate Law', 'url' => '/services/corporate-law', 'type' => 'link', 'parent_id' => $legalServices->id, 'order' => 1]);
                Menu::create(['label' => 'IT & Cyber Law', 'url' => '/services/it-cyber-law', 'type' => 'link', 'parent_id' => $legalServices->id, 'order' => 2]);
                Menu::create(['label' => 'Contract Drafting', 'url' => '/services/contract-drafting', 'type' => 'link', 'parent_id' => $legalServices->id, 'order' => 3]);
                Menu::create(['label' => 'Compliance & Advisory', 'url' => '/services/compliance-advisory', 'type' => 'link', 'parent_id' => $legalServices->id, 'order' => 4]);
                
                // IT Consulting submenu
                $itConsulting = Menu::create([
                    'label' => 'IT Consulting',
                    'url' => '#',
                    'type' => 'dropdown',
                    'parent_id' => $menuItem->id,
                    'order' => 2,
                ]);
                
                Menu::create(['label' => 'Software Architecture', 'url' => '/services/software-architecture', 'type' => 'link', 'parent_id' => $itConsulting->id, 'order' => 1]);
                Menu::create(['label' => 'Cloud & DevOps', 'url' => '/services/cloud-devops', 'type' => 'link', 'parent_id' => $itConsulting->id, 'order' => 2]);
                Menu::create(['label' => 'Cybersecurity Consulting', 'url' => '/services/cybersecurity-consulting', 'type' => 'link', 'parent_id' => $itConsulting->id, 'order' => 3]);
                Menu::create(['label' => 'IT Compliance', 'url' => '/services/it-compliance', 'type' => 'link', 'parent_id' => $itConsulting->id, 'order' => 4]);
            }
        }

        // Create sample services
        $legalServices = [
            ['name' => 'Corporate Law', 'slug' => 'corporate-law', 'description' => 'Expert legal guidance for corporate matters', 'category' => 'legal'],
            ['name' => 'IT & Cyber Law', 'slug' => 'it-cyber-law', 'description' => 'Specialized legal services for IT and cybersecurity', 'category' => 'legal'],
            ['name' => 'Contract Drafting', 'slug' => 'contract-drafting', 'description' => 'Professional contract drafting and review', 'category' => 'legal'],
            ['name' => 'Compliance & Advisory', 'slug' => 'compliance-advisory', 'description' => 'Regulatory compliance and legal advisory services', 'category' => 'legal'],
        ];

        $itServices = [
            ['name' => 'Software Architecture', 'slug' => 'software-architecture', 'description' => 'Design and implement scalable software solutions', 'category' => 'it_consulting'],
            ['name' => 'Cloud & DevOps', 'slug' => 'cloud-devops', 'description' => 'Cloud infrastructure and DevOps implementation', 'category' => 'it_consulting'],
            ['name' => 'Cybersecurity Consulting', 'slug' => 'cybersecurity-consulting', 'description' => 'Comprehensive cybersecurity assessment and solutions', 'category' => 'it_consulting'],
            ['name' => 'IT Compliance', 'slug' => 'it-compliance', 'description' => 'IT governance and compliance consulting', 'category' => 'it_consulting'],
        ];

        foreach (array_merge($legalServices, $itServices) as $index => $service) {
            Service::create(array_merge($service, ['order' => $index + 1]));
        }

        // Create sample notifications
        Notification::create([
            'title' => 'New Legal Updates Available',
            'content' => 'Stay informed about the latest changes in corporate law',
            'type' => 'legal_update',
            'is_active' => true,
            'order' => 1,
        ]);

        Notification::create([
            'title' => 'IT Security Best Practices',
            'content' => 'Learn about the latest cybersecurity trends and best practices',
            'type' => 'it_highlight',
            'is_active' => true,
            'order' => 2,
        ]);
    }
}

