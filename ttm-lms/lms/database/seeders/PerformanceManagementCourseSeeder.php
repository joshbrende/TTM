<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PerformanceManagementCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create an instructor (use facilitator user or create one)
        $instructor = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->first();

        if (!$instructor) {
            // Create a default instructor if none exists
            $instructor = User::create([
                'name' => 'TTM',
                'surname' => 'Instructor',
                'email' => 'instructor@ttm-group.co.za',
                'password' => bcrypt('password123'),
            ]);
            $instructor->assignRole('instructor');
        }

        // Create the course
        $course = Course::create([
            'title' => 'Performance Management and Monitoring Using AI in the Public Sector',
            'slug' => 'performance-management-ai-public-sector-2026',
            'short_description' => '3-Day Intensive Training Programme: Advancing the 2026 Developmental Agenda Through Intelligent Oversight',
            'description' => 'In an era where South African municipalities face unprecedented challenges—from R306.7 billion in municipal debt to deteriorating infrastructure and service delivery backlogs—the need for intelligent, data-driven performance management has never been more critical. This comprehensive 3-day course addresses the urgent need for municipalities to leverage Artificial Intelligence (AI) and intelligent oversight systems to meet SALGA\'s 2026 developmental agenda.',
            'instructor_id' => $instructor->id,
            'status' => 'published',
            'access' => 'free',
            'duration' => 3, // 3 days
            'price' => 15000.00,
            'meta_title' => 'Performance Management and Monitoring Using AI in the Public Sector | TTM Group',
            'meta_description' => '3-Day Intensive Training Programme on AI-Enabled Performance Management for South African Municipalities. Learn to leverage AI for intelligent oversight and advance the 2026 developmental agenda.',
            'meta_keywords' => 'AI training, performance management, public sector, SALGA, municipal governance, AI monitoring, data analytics, South Africa',
            'curriculum' => [
                'day1' => [
                    'title' => 'Day 1: Foundations of AI-Enabled Performance Management',
                    'modules' => ['Module 1: Understanding SALGA 2026 Context', 'Module 2: AI Fundamentals for Public Sector', 'Module 3: Performance Management Framework Design', 'Module 4: Data Foundation for AI']
                ],
                'day2' => [
                    'title' => 'Day 2: Implementing AI-Powered Monitoring Systems',
                    'modules' => ['Module 5: AI-Powered KPI Dashboards', 'Module 6: Financial Performance Monitoring with AI', 'Module 7: Service Delivery Monitoring', 'Module 8: Compliance and Risk Monitoring']
                ],
                'day3' => [
                    'title' => 'Day 3: Advanced Applications and Implementation',
                    'modules' => ['Module 9: Predictive Analytics for Municipal Planning', 'Module 10: Citizen Engagement and Feedback Systems', 'Module 11: AI Implementation Roadmap', 'Module 12: Action Planning Workshop']
                ]
            ],
        ]);

        // Create units for Day 1
        $this->createUnit($course, 1, 'Day 1: Opening & Course Overview', 
            'Registration, networking, course materials distribution. Welcome address, course objectives, participant introductions, expectations setting.',
            '08:00 - 09:00');

        $this->createUnit($course, 2, 'Module 1: Understanding SALGA 2026 Context', 
            'SALGA\'s six strategic outcomes, critical challenges (R306.7B debt, 213-day collection period), MTSF alignment, performance management requirements. AI-powered analysis of SALGA APP, dashboard showing municipal performance against SALGA outcomes, predictive modeling of performance gaps.',
            '09:00 - 10:30');

        $this->createUnit($course, 3, 'Module 2: AI Fundamentals for Public Sector', 
            'What is AI? (Machine Learning, Natural Language Processing, Computer Vision), AI vs Traditional Analytics, AI applications in government globally, Ethical AI and public sector considerations, Data privacy and POPI Act compliance. Live demo of AI tools, AI-powered document analysis, sentiment analysis of citizen feedback.',
            '11:00 - 12:30');

        $this->createUnit($course, 4, 'Module 3: Performance Management Framework Design', 
            'Results-based performance management, Theory of Change and Logic Models, Outcome, output, and impact indicators, Linking IDPs, SDBIPs, and budgets, District Development Model (DDM) integration. AI-assisted indicator selection, automated linkage between planning documents, natural language processing to extract KPIs from IDPs.',
            '13:30 - 15:00');

        $this->createUnit($course, 5, 'Module 4: Data Foundation for AI', 
            'Data quality and governance, Data collection methods and systems, Data integration challenges, Big data in municipal context, Data-as-a-Service concepts. AI-powered data quality assessment, automated data cleaning and validation, data integration using AI tools, data cataloging and discovery.',
            '15:15 - 16:45');

        // Create units for Day 2
        $this->createUnit($course, 6, 'Module 5: AI-Powered KPI Dashboards', 
            'Real-time vs batch reporting, Dashboard design principles, KPI selection and weighting, Visual analytics best practices, Mobile and responsive dashboards. Hands-on: Building AI-powered dashboards, Automated KPI calculation and updates, Predictive indicators, Anomaly detection and alerts, Natural language generation for insights.',
            '09:00 - 10:30');

        $this->createUnit($course, 7, 'Module 6: Financial Performance Monitoring with AI', 
            'Revenue collection optimization, Budget variance analysis, Debt management strategies, Fraud detection and prevention, Financial forecasting. AI-powered revenue collection prediction, Automated debt prioritization algorithms, Fraud detection using machine learning, Predictive financial modeling, Automated budget variance explanations.',
            '11:00 - 12:30');

        $this->createUnit($course, 8, 'Module 7: Service Delivery Monitoring', 
            'Service delivery standards (accessibility, affordability, quality), Infrastructure monitoring, Citizen satisfaction measurement, Service delivery analytics, Performance benchmarking. IoT sensor data analysis for infrastructure, Predictive maintenance scheduling, Sentiment analysis of citizen feedback, Service delivery optimization algorithms, Automated service quality scoring.',
            '13:30 - 15:00');

        $this->createUnit($course, 9, 'Module 8: Compliance and Risk Monitoring', 
            'MFMA compliance monitoring, Legislative compliance tracking, Risk identification and assessment, Early warning systems, Audit preparation. Automated compliance checking against legislation, Risk scoring algorithms, Early warning system for governance risks, AI-assisted audit trail analysis, Predictive risk modeling.',
            '15:15 - 16:45');

        // Create units for Day 3
        $this->createUnit($course, 10, 'Module 9: Predictive Analytics for Municipal Planning', 
            'Predictive modeling fundamentals, Demand forecasting, Resource allocation optimization, Scenario planning, Long-term trend analysis. Population growth prediction models, Service demand forecasting, Infrastructure lifecycle prediction, Budget forecasting with AI, Climate change impact modeling.',
            '09:00 - 10:30');

        $this->createUnit($course, 11, 'Module 10: Citizen Engagement and Feedback Systems', 
            'Digital citizen engagement platforms, Feedback collection and analysis, Complaint management systems, Public participation in IDP processes, Transparency and accountability. AI-powered chatbots for citizen queries, Sentiment analysis of social media and feedback, Automated complaint categorization and routing, Natural language processing of public submissions, Predictive citizen satisfaction modeling.',
            '11:00 - 12:30');

        $this->createUnit($course, 12, 'Module 11: AI Implementation Roadmap', 
            'Change management for AI adoption, Phased implementation approach, Resource requirements (budget, skills, technology), Vendor selection and partnerships, Success metrics and evaluation. AI maturity assessment tool, Implementation planning templates, ROI calculator for AI projects, Risk assessment for AI implementation, Success factor analysis.',
            '13:30 - 15:00');

        $this->createUnit($course, 13, 'Module 12: Action Planning Workshop', 
            'Individual/team action plan development, Prioritization of AI initiatives, Resource identification, Timeline development, Success metrics definition. AI-assisted action plan generation, Template-based planning tools, Peer review and feedback, Expert consultation, Plan validation.',
            '15:15 - 16:30');

        $this->createUnit($course, 14, 'Course Closure & Certification', 
            'Action plan presentations (selected), Course evaluation, Certificate distribution, Next steps and support resources, Networking and closing remarks. Digital certificates, Online community platform access, Resource library access, Follow-up support information.',
            '16:30 - 17:00');

        $this->command->info('Performance Management AI Course created successfully!');
        $this->command->info('Course ID: ' . $course->id);
        $this->command->info('Course Slug: ' . $course->slug);
        $this->command->info('Total Units Created: 14');
    }

    private function createUnit(Course $course, int $order, string $title, string $content, string $timeSlot = ''): Unit
    {
        $slug = Str::slug($title);
        
        // Ensure unique slug
        $baseSlug = $slug;
        $counter = 1;
        while (Unit::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $fullContent = $content;
        if ($timeSlot) {
            $fullContent = "**Time Slot:** {$timeSlot}\n\n" . $content;
        }

        return Unit::create([
            'course_id' => $course->id,
            'title' => $title,
            'slug' => $slug,
            'content' => $fullContent,
            'description' => Str::limit($content, 200),
            'order' => $order,
            'unit_type' => 'text',
            'is_free' => true,
            'is_draft' => false,
        ]);
    }
}
