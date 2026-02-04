<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Unit;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class Module1ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find the course
        $course = Course::where('slug', 'performance-management-ai-public-sector-2026')->first();
        
        if (!$course) {
            $this->command->error('Course not found. Please run PerformanceManagementCourseSeeder first.');
            return;
        }

        // Find Module 1 unit
        $module1 = Unit::where('course_id', $course->id)
            ->where('title', 'LIKE', '%Module 1: Understanding SALGA 2026 Context%')
            ->first();

        if (!$module1) {
            $this->command->error('Module 1 unit not found.');
            return;
        }

        // Update Module 1 with comprehensive content
        $module1->update([
            'content' => $this->getModule1Content(),
            'description' => 'Comprehensive understanding of SALGA\'s six strategic outcomes, critical municipal challenges, and how AI can support the 2026 developmental agenda.',
        ]);

        $this->command->info('Module 1 content updated successfully!');

        // Create Quiz for Module 1
        $quiz = Quiz::firstOrCreate(
            [
                'course_id' => $course->id,
                'slug' => 'module-1-understanding-salga-2026-context-quiz',
            ],
            [
                'title' => 'Module 1: Understanding SALGA 2026 Context - Assessment',
                'description' => 'Test your understanding of SALGA\'s strategic outcomes, municipal challenges, and the role of AI in advancing the 2026 developmental agenda.',
                'instructions' => 'This quiz consists of multiple choice questions. Read each question carefully and select the best answer. You have 30 minutes to complete this assessment. A passing score of 70% is required.',
                'duration' => 30, // 30 minutes
                'pass_percentage' => 70,
                'max_attempts' => 3,
                'randomize_questions' => false,
                'show_results' => true,
                'show_correct_answers' => true,
                'total_points' => 100,
                'grading_type' => 'auto',
                'assessment_type' => 'formative',
            ]
        );

        $this->command->info('Quiz created successfully!');

        // Create Questions for the Quiz
        $questions = $this->getModule1Questions();
        
        foreach ($questions as $index => $questionData) {
            Question::updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'order' => $index + 1,
                ],
                [
                    'question' => $questionData['question'],
                    'type' => 'multiple_choice',
                    'options' => $questionData['options'],
                    'correct_answers' => $questionData['correct_answers'],
                    'points' => $questionData['points'] ?? 10,
                    'explanation' => $questionData['explanation'] ?? null,
                ]
            );
        }

        $this->command->info('Questions created successfully!');
        $this->command->info('Total Questions: ' . count($questions));
        $this->command->info('Quiz ID: ' . $quiz->id);
    }

    private function getModule1Content(): string
    {
        return <<<'CONTENT'
# Module 1: Understanding SALGA 2026 Context

**Time Slot:** 09:00 - 10:30

## Introduction

Welcome to Module 1! This module provides the foundational context for understanding why AI-enabled performance management is critical for South African municipalities in 2026. We will explore SALGA's strategic framework, the challenges municipalities face, and how intelligent oversight systems can transform municipal governance.

---

## 1. SALGA's Strategic Context

### 1.1 Vision and Mission

**SALGA's Vision:**
An association that leads innovation through cutting-edge quality and sustainable service delivery to member municipalities for better services to communities.

**SALGA's Mission:**
To be consultative, informed, mandated, credible, accountable and protect the interests of membership and act as a catalyst for developmental local government.

### 1.2 Core Values

SALGA operates on four core values that guide its approach to supporting municipalities:

- **Responsive**: Quick and flexible in responding to member needs
- **Innovative**: Exploring new ways and providing fresh, unconventional services
- **Dynamic**: Flexible and adapting to change
- **Excellence**: Serving members with pride and excellence

### 1.3 The 5 R's Framework

SALGA's strategic approach is built on five key principles:

1. **Reform**: Build new approaches beyond current difficulties
2. **Reimagine**: Relook at how things are done to enhance local government functioning
3. **Return**: Refine processes to return municipalities to better positions
4. **Resilience**: Remain true to the course and fight through until solutions are found
5. **Resolve**: Explore new ways and provide members with fresh services

---

## 2. SALGA's Six Strategic Outcomes for 2026

Understanding these outcomes is essential for aligning municipal performance management with SALGA's developmental agenda.

### Outcome 1: SALGA as an Agile Force of Influence

**Key Requirements:**
- Strengthen capacity and unite political and administrative capabilities
- Develop leadership with systems thinking approach
- Provide measurable value-add while maintaining clean audit findings
- Harness business efficiencies and growth opportunities
- Improve advocacy skills, lobbying capacity, and labour relations expertise
- Profile as professional body providing validated data and knowledge

**Result Areas:**
- Inclusive leadership and team development
- Innovative decision-making
- Financial viability

**AI Application:** AI can support this outcome through:
- Data-driven decision-making tools
- Automated performance tracking
- Predictive analytics for risk management
- Intelligent knowledge management systems

### Outcome 2: Customised Innovative Solutions

**Key Requirements:**
- Digitise planning, monitoring and evaluation processes
- Develop standards for local government (Redbook approach)
- Manage and interpret big data to benefit municipalities
- Develop and standardise appropriate technology for LG
- Revise relevant legislation and policies
- Establish research capability and lessons learned portal

**Result Areas:**
- Customer-centric digital transformation
- Evidence-based decision making (Research)
- Revised processes and standards (Redbook)
- Knowledge sharing

**AI Application:** This outcome directly aligns with AI implementation:
- AI-powered data analytics platforms
- Automated monitoring and evaluation systems
- Machine learning for pattern recognition in municipal data
- Natural language processing for document analysis

### Outcome 3: Capable and Reputable Local Government

**Key Requirements:**
- Build capacity for skilled and competent leadership
- Develop leadership (political and administrative) with results-based planning
- Embed systems thinking for problem-solving
- Practice ethical leadership
- Improve employer-employee relationships
- Ensure legal compliance and by-law enforcement
- Standardise recruitment-to-retirement processes
- Implement remunerative performance management system
- Ensure rigorous political oversight
- Investigate powers and functions to create functional municipal model
- Support District Development Model (DDM)

**Result Areas:**
- Capacitated local government
- Skilled and competent leadership
- Sound local government decision-making
- Revised legislative frameworks, policies and assumptions
- Clarified powers and functions

**AI Application:** AI supports this through:
- Automated compliance monitoring
- Performance management dashboards
- Skills gap analysis using AI
- Predictive analytics for capacity planning

### Outcome 4: Effective Networks and IGR

**Key Requirements:**
- Actively participate in intergovernmental relations (IGR) structures
- Provide common policy positions driven by members' mandates
- Establish strategic networks and public-private partnerships
- Support integrated planning (IDP/DDM)
- Coordinate delivery across three spheres of government
- Reduce red-tape and coordinate policy/legislation development

**Result Areas:**
- Functional IGR structures and systems
- Coordinated networking and stakeholder relations
- Strategic partnerships
- Integrated planning (IDP, DDM)
- Municipal legislative compliance enforcement

**AI Application:** AI can enhance IGR through:
- Integrated data platforms across spheres
- Automated policy alignment checking
- Network analysis for partnership identification
- Real-time coordination dashboards

### Outcome 5: Inclusive Socio-Economic Return

**Key Requirements:**
- Support appropriate financial planning
- Source equitable and adequate share from intergovernmental transfers
- Implement effective revenue collection instruments
- Develop alternative revenue streams
- Ensure effective and efficient utilisation of allocated financials
- Eliminate fiscal leakages and inefficiencies
- Practice accountability, transparency and good financial governance
- Achieve spatial justice through aligned municipal spatial development plans
- Improve local government services and infrastructure
- Ensure equitable and sustainable access to quality basic services

**Result Areas:**
- Spatial justice
- Improved access to reliable and quality services
- Social cohesion and active citizenry
- Financially viable Local Government

**AI Application:** Critical AI applications include:
- AI-powered revenue collection optimization
- Predictive financial modeling
- Fraud detection systems
- Service delivery optimization algorithms
- Infrastructure monitoring with IoT and AI

### Outcome 6: Developmental Growth for Global Competitiveness

**Key Requirements:**
- Create conducive business climate to attract and retain investments
- Revive existing industrial infrastructure (reindustrialisation)
- Position local government as global investment destination
- Identify, package and develop strategies for rural, township and regional economies
- Replicate Building Inclusive Green Municipalities (BIGM) project
- Accelerate Green Economy initiatives as alternative revenue generation

**Result Areas:**
- Global economic investment in municipal areas
- Improved business climate
- Improved Local Economic Development
- Green economy

**AI Application:** AI supports economic development through:
- Investment attraction analytics
- Economic forecasting models
- Green economy optimization
- Market analysis for LED strategies

---

## 3. Critical Municipal Challenges

Understanding these challenges is essential for designing effective AI solutions.

### 3.1 Financial Management Challenges

**The Debt Crisis:**
- **R306.7 billion** in municipal debt (as at September 2023)
- **64% of outstanding debt is irrecoverable**
- **Average debt collection period of 213 days** (target: under 90 days)
- Chronic underfunding: Municipalities receive only **9.1% of nationally raised revenue** but are responsible for **46% of constitutional functions**

**Impact:**
- Cash flow constraints
- Inability to maintain infrastructure
- Service delivery failures
- Credit rating downgrades

**AI Solution Potential:**
- Predictive revenue collection models
- Automated debt prioritization
- Fraud detection systems
- Financial forecasting tools

### 3.2 Service Delivery Challenges

**Infrastructure Degradation:**
- Degenerating water, sanitation, and electricity infrastructure
- Non-existent or poor services in many communities
- Service delivery disparities (especially rural areas)
- Inadequate technical and planning capacity

**Impact:**
- Citizen dissatisfaction
- Health and safety risks
- Economic stagnation
- Social unrest

**AI Solution Potential:**
- IoT sensors for infrastructure monitoring
- Predictive maintenance scheduling
- Service demand forecasting
- Citizen feedback analysis

### 3.3 Governance and Compliance Challenges

**Compliance Issues:**
- Non-compliance with statutory requirements (MFMA, Labour Relations Act)
- Irregular expenditures and procurement violations
- Political interference in operations
- Resistance to external oversight

**Impact:**
- Audit findings and disclaimers
- Loss of public trust
- Legal consequences
- Reduced intergovernmental transfers

**AI Solution Potential:**
- Automated compliance monitoring
- Risk scoring algorithms
- Early warning systems
- Audit trail analysis

### 3.4 Capacity and Skills Challenges

**Skills Gaps:**
- Lack of big data analytical skills
- High turnover of councillors (two-thirds new deployees every 5 years)
- Lack of skilled mayors and councillors
- Under-capacitated Municipal Public Accounts Committees (MPACs)

**Impact:**
- Poor decision-making
- Inefficient operations
- Inability to leverage technology
- Knowledge loss

**AI Solution Potential:**
- AI-assisted decision support
- Automated reporting and analysis
- Knowledge management systems
- Skills gap analysis tools

---

## 4. Alignment with National Priorities (MTSF)

Municipal performance must align with the Medium-Term Strategic Framework (MTSF) priorities:

### Priority 1: A Capable, Ethical and Developmental State
- Improved leadership, governance, and accountability
- Functional, efficient, and integrated government
- Professional, meritocratic, and ethical public administration

### Priority 2: Economic Transformation and Job Creation
- Improve competitiveness through ICT adoption
- Innovation
- More decent jobs created and sustained

### Priority 4: Consolidating the Social Wage through Reliable and Quality Basic Services
- Community development interventions
- Improved access to basic services

### Priority 5: Spatial Integration, Human Settlements and Local Government
- Improved access to basic services
- Shared national spatial vision
- Functional sub-national regional development
- Climate change preparedness

### Priority 6: Social Cohesion and Safer Communities
- Promoting active citizenry and leadership
- Improvement in corruption perception
- Fostering constitutional values

---

## 5. The Role of AI in Addressing These Challenges

### 5.1 Why AI Now?

The convergence of three factors makes AI adoption critical:

1. **Data Availability**: Municipalities generate vast amounts of data
2. **Computing Power**: Cloud computing makes AI accessible
3. **Proven Applications**: AI has demonstrated value in similar contexts globally

### 5.2 AI as a Force Multiplier

AI doesn't replace human judgment but enhances it by:
- Processing vast amounts of data quickly
- Identifying patterns humans might miss
- Providing real-time insights
- Automating routine tasks
- Enabling predictive capabilities

### 5.3 Strategic AI Applications

**For Financial Management:**
- Revenue collection optimization
- Fraud detection
- Budget forecasting
- Debt management

**For Service Delivery:**
- Infrastructure monitoring
- Demand forecasting
- Quality assurance
- Citizen engagement

**For Governance:**
- Compliance monitoring
- Risk management
- Performance tracking
- Transparency

---

## 6. Key Takeaways

1. **SALGA's six strategic outcomes** provide the framework for municipal performance in 2026
2. **Critical challenges** (R306.7B debt, 213-day collection period, infrastructure degradation) require innovative solutions
3. **AI can be a transformative tool** when aligned with SALGA outcomes and municipal needs
4. **Integrated planning** (IDP, SDBIP, Budget, DDM) is essential for effective performance management
5. **Data-driven decision making** is no longer optional—it's a requirement for survival

---

## 7. Reflection Questions

Before proceeding to the quiz, consider:

1. Which SALGA strategic outcome is most relevant to your municipality's current challenges?
2. How could AI help address the R306.7 billion debt challenge?
3. What data does your municipality currently collect that could be leveraged with AI?
4. Which outcome areas would benefit most from AI-enabled performance management in your context?

---

## Next Steps

After completing this module and the assessment, you will:
- Understand the fundamentals of AI in Module 2
- Learn to design performance management frameworks in Module 3
- Explore data foundations for AI in Module 4

**Remember:** The goal is not just to understand SALGA's requirements, but to see how AI can be a practical tool for achieving them.

---

*This module content is based on SALGA's 2025-2026 Annual Performance Plan and municipal performance data as of 2023-2024.*
CONTENT;
    }

    private function getModule1Questions(): array
    {
        return [
            [
                'question' => 'What is SALGA\'s vision?',
                'options' => [
                    'A' => 'To be the largest municipal association in Africa',
                    'B' => 'An association that leads innovation through cutting-edge quality and sustainable service delivery to member municipalities for better services to communities',
                    'C' => 'To eliminate all municipal debt by 2026',
                    'D' => 'To digitize all municipal operations by 2026',
                ],
                'correct_answers' => ['B'],
                'points' => 10,
                'explanation' => 'SALGA\'s vision emphasizes innovation, quality, and sustainable service delivery to member municipalities, ultimately benefiting communities. This vision guides all strategic outcomes and initiatives.',
            ],
            [
                'question' => 'How many strategic outcomes does SALGA have for 2026?',
                'options' => [
                    'A' => 'Four',
                    'B' => 'Five',
                    'C' => 'Six',
                    'D' => 'Seven',
                ],
                'correct_answers' => ['C'],
                'points' => 10,
                'explanation' => 'SALGA has six strategic outcomes: 1) Agile Force of Influence, 2) Customised Innovative Solutions, 3) Capable and Reputable Local Government, 4) Effective Networks and IGR, 5) Inclusive Socio-Economic Return, and 6) Developmental Growth for Global Competitiveness.',
            ],
            [
                'question' => 'What is the current municipal debt in South Africa (as at September 2023)?',
                'options' => [
                    'A' => 'R150.5 billion',
                    'B' => 'R206.3 billion',
                    'C' => 'R306.7 billion',
                    'D' => 'R450.2 billion',
                ],
                'correct_answers' => ['C'],
                'points' => 10,
                'explanation' => 'As at September 2023, South African municipalities had accumulated R306.7 billion in debt. This represents a critical challenge that requires innovative solutions, including AI-powered revenue collection and debt management systems.',
            ],
            [
                'question' => 'What percentage of municipal debt is considered irrecoverable?',
                'options' => [
                    'A' => '45%',
                    'B' => '54%',
                    'C' => '64%',
                    'D' => '74%',
                ],
                'correct_answers' => ['C'],
                'points' => 10,
                'explanation' => '64% of the outstanding municipal debt (R306.7 billion) is considered irrecoverable. This highlights the urgent need for better debt management, revenue collection optimization, and preventive measures that AI can support.',
            ],
            [
                'question' => 'What is the average debt collection period for South African municipalities?',
                'options' => [
                    'A' => '150 days',
                    'B' => '180 days',
                    'C' => '213 days',
                    'D' => '250 days',
                ],
                'correct_answers' => ['C'],
                'points' => 10,
                'explanation' => 'The average debt collection period is 213 days, which is significantly higher than the target of under 90 days. AI-powered revenue collection systems can help reduce this period by optimizing collection strategies and identifying high-priority accounts.',
            ],
            [
                'question' => 'Which SALGA strategic outcome focuses on digital transformation and big data management?',
                'options' => [
                    'A' => 'Outcome 1: Agile Force of Influence',
                    'B' => 'Outcome 2: Customised Innovative Solutions',
                    'C' => 'Outcome 3: Capable and Reputable Local Government',
                    'D' => 'Outcome 4: Effective Networks and IGR',
                ],
                'correct_answers' => ['B'],
                'points' => 10,
                'explanation' => 'Outcome 2: Customised Innovative Solutions specifically focuses on digitizing planning, monitoring and evaluation processes, managing and interpreting big data, and developing appropriate technology for local government. This outcome directly aligns with AI implementation.',
            ],
            [
                'question' => 'What percentage of nationally raised revenue do municipalities receive, despite being responsible for 46% of constitutional functions?',
                'options' => [
                    'A' => '6.5%',
                    'B' => '9.1%',
                    'C' => '12.3%',
                    'D' => '15.7%',
                ],
                'correct_answers' => ['B'],
                'points' => 10,
                'explanation' => 'Municipalities receive only 9.1% of nationally raised revenue but are responsible for 46% of constitutional functions. This chronic underfunding creates significant challenges that require innovative financial management and resource optimization, areas where AI can provide substantial value.',
            ],
            [
                'question' => 'Which outcome focuses on financial sustainability, revenue collection, and service delivery?',
                'options' => [
                    'A' => 'Outcome 3: Capable and Reputable Local Government',
                    'B' => 'Outcome 4: Effective Networks and IGR',
                    'C' => 'Outcome 5: Inclusive Socio-Economic Return',
                    'D' => 'Outcome 6: Developmental Growth for Global Competitiveness',
                ],
                'correct_answers' => ['C'],
                'points' => 10,
                'explanation' => 'Outcome 5: Inclusive Socio-Economic Return focuses on financial planning, revenue collection, eliminating fiscal leakages, improving services and infrastructure, and ensuring equitable access to quality basic services. This outcome directly addresses the R306.7 billion debt challenge.',
            ],
            [
                'question' => 'What does DDM stand for in the context of SALGA\'s strategic framework?',
                'options' => [
                    'A' => 'Digital Data Management',
                    'B' => 'District Development Model',
                    'C' => 'Data-Driven Monitoring',
                    'D' => 'Developmental Delivery Mechanism',
                ],
                'correct_answers' => ['B'],
                'points' => 10,
                'explanation' => 'DDM stands for District Development Model, which is a key component of integrated planning. SALGA supports DDM implementation as part of Outcome 3 (Capable and Reputable Local Government) and Outcome 4 (Effective Networks and IGR).',
            ],
            [
                'question' => 'Which of the following is NOT one of SALGA\'s core values?',
                'options' => [
                    'A' => 'Responsive',
                    'B' => 'Innovative',
                    'C' => 'Dynamic',
                    'D' => 'Transparent',
                ],
                'correct_answers' => ['D'],
                'points' => 10,
                'explanation' => 'SALGA\'s four core values are: Responsive, Innovative, Dynamic, and Excellence. While transparency is important in governance, it is not listed as one of SALGA\'s core values. However, transparency is emphasized in Outcome 5 (Inclusive Socio-Economic Return) as part of accountability and good financial governance.',
            ],
        ];
    }
}
