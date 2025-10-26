<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CourseContent;

class SampleCoursesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Angular JS',
                'description' => 'Learn Angular JS from basic to advanced level with hands-on projects and real-world applications.',
                'image_path' => 'images/image 6.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'Angular JS is a JavaScript-based open-source front-end web framework for developing single-page applications. It was maintained mainly by Google and a community of individuals and corporations.',
                    'course_logo' => 'images/image 6.png',
                    'highlight' => 'Basic to Advance Level Coding',
                    'objectives' => "Utilizing AngularJS formats adequately\nQuestioning and adjusting information in various databases and getting to be plainly gifted with the API\nQuickly making perplexing structures\nUnderstanding two-way (proportional) information authoritative\nPresenting route usefulness in web applications\nOverseeing conditions with Injection frameworks\nSecuring web applications from dangers and pernicious clients\nBuilding different AngularJS orders\nOrganizing the web application utilizing the vigorous index structure\nOrganizing, composing, and ultimately sending the application",
                    'course_content' => json_encode([
                        [
                            'title' => 'Introduction to React', 
                            'content' => 'Learn the basics of React framework and component-based architecture',
                            'sub_items' => [
                                'What is React?',
                                'Setting up React Environment',
                                'Your First React App',
                                'Understanding JSX',
                                'Components Overview'
                            ]
                        ],
                        [
                            'title' => 'HTML Foundation', 
                            'content' => 'Master HTML fundamentals for web development',
                            'sub_items' => [
                                'HTML Structure and Syntax',
                                'Semantic HTML Elements',
                                'Forms and Input Elements',
                                'HTML5 Features',
                                'Accessibility Best Practices'
                            ]
                        ],
                        [
                            'title' => 'CSS Styling', 
                            'content' => 'Style your applications with modern CSS',
                            'sub_items' => [
                                'CSS Selectors and Properties',
                                'Flexbox Layout',
                                'CSS Grid System',
                                'Responsive Design',
                                'CSS Animations and Transitions'
                            ]
                        ],
                        [
                            'title' => 'Bootstrap Framework', 
                            'content' => 'Rapid UI development with Bootstrap',
                            'sub_items' => [
                                'Bootstrap Grid System',
                                'Components and Utilities',
                                'Responsive Design',
                                'Customizing Bootstrap',
                                'Bootstrap Icons and Themes'
                            ]
                        ],
                        [
                            'title' => 'JavaScript Fundamentals', 
                            'content' => 'Core JavaScript concepts and DOM manipulation',
                            'sub_items' => [
                                'Variables and Data Types',
                                'Functions and Scope',
                                'Arrays and Objects',
                                'DOM Manipulation',
                                'Event Handling',
                                'Async JavaScript (Promises, Async/Await)'
                            ]
                        ],
                        [
                            'title' => 'React Components', 
                            'content' => 'Building reusable components in React',
                            'sub_items' => [
                                'Functional Components',
                                'Class Components',
                                'Props and State',
                                'Component Lifecycle',
                                'Event Handling in React'
                            ]
                        ],
                        [
                            'title' => 'State Management', 
                            'content' => 'Managing application state effectively',
                            'sub_items' => [
                                'useState Hook',
                                'useEffect Hook',
                                'Context API',
                                'Redux Basics',
                                'State Best Practices'
                            ]
                        ],
                        [
                            'title' => 'React Router', 
                            'content' => 'Navigation and routing in React applications',
                            'sub_items' => [
                                'Setting up React Router',
                                'Route Components',
                                'Navigation and Links',
                                'Route Parameters',
                                'Protected Routes'
                            ]
                        ]
                    ]),
                    'projects' => json_encode([
                        ['title' => 'Angular Hello World Project', 'description' => 'Hello, World offers a tremendous opportunity to hone your skills if you are just starting with Angular and Typescript.', 'bgColor' => '#ffb246'],
                        ['title' => 'Angular Bare Bones project', 'description' => '', 'bgColor' => '#fda93b'],
                        ['title' => 'Data Binding In Forms', 'description' => '', 'bgColor' => '#fe9c2d'],
                        ['title' => 'Angular Projects On Local Storage', 'description' => '', 'bgColor' => '#ff9124'],
                        ['title' => 'Admin Panel Framework', 'description' => '', 'bgColor' => '#ff9124'],
                        ['title' => 'AngularJS In Patterns', 'description' => '', 'bgColor' => '#fd8419'],
                        ['title' => 'NGRX Libraries', 'description' => '', 'bgColor' => '#fd780d'],
                        ['title' => 'Data Binding In Forms', 'description' => '', 'bgColor' => '#fd6d03']
                    ]),
                    'tools' => ['Angular CLI', 'TypeScript', 'Node.js', 'npm'],
                    'platforms' => ['Visual Studio Code', 'Chrome DevTools']
                ]
            ],
            [
                'title' => 'React JS',
                'description' => 'Master React JS with modern hooks, state management, and component-based architecture.',
                'image_path' => 'images/image 20.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'React is a JavaScript library for building user interfaces. It lets you compose complex UIs from small and isolated pieces of code called components.',
                    'course_logo' => 'images/image 20.png',
                    'highlight' => 'Modern React with Hooks',
                    'objectives' => "Understanding React fundamentals\nBuilding reusable components\nManaging state with hooks\nHandling events and forms\nWorking with APIs\nImplementing routing\nTesting React applications\nDeploying React apps",
                    'course_content' => json_encode([
                        [
                            'title' => 'Introduction to React', 
                            'content' => 'Get started with React fundamentals and core concepts',
                            'sub_items' => [
                                'What is React and its Benefits',
                                'Understanding Virtual DOM',
                                'JSX Syntax and Expressions',
                                'Setting up React Environment',
                                'Your First React Component'
                            ]
                        ],
                        [
                            'title' => 'React Components', 
                            'content' => 'Master component creation and management',
                            'sub_items' => [
                                'Functional Components',
                                'Class Components (Legacy)',
                                'Props and PropTypes',
                                'Component Composition',
                                'Conditional Rendering'
                            ]
                        ],
                        [
                            'title' => 'State Management', 
                            'content' => 'Handle component state and side effects',
                            'sub_items' => [
                                'useState Hook Basics',
                                'useEffect Hook and Dependencies',
                                'useContext for Global State',
                                'Custom Hooks',
                                'State Best Practices'
                            ]
                        ],
                        [
                            'title' => 'Event Handling & Forms', 
                            'content' => 'Manage user interactions and form inputs',
                            'sub_items' => [
                                'Event Handlers in React',
                                'Controlled vs Uncontrolled Components',
                                'Form Validation',
                                'Handling Multiple Inputs',
                                'Form Libraries (Formik, React Hook Form)'
                            ]
                        ],
                        [
                            'title' => 'React Router', 
                            'content' => 'Implement navigation and routing in React apps',
                            'sub_items' => [
                                'Installing and Setting up Router',
                                'Route Components and Paths',
                                'Navigation with Link and NavLink',
                                'Dynamic Routes and Parameters',
                                'Protected Routes and Authentication'
                            ]
                        ],
                        [
                            'title' => 'API Integration', 
                            'content' => 'Connect React apps with external APIs',
                            'sub_items' => [
                                'Fetch API Basics',
                                'Using Axios for HTTP Requests',
                                'Handling Loading States',
                                'Error Handling and Validation',
                                'Data Caching and Optimization'
                            ]
                        ]
                    ]),
                    'projects' => json_encode([
                        ['title' => 'Todo App', 'description' => 'Build a complete todo application with CRUD operations', 'bgColor' => '#61dafb'],
                        ['title' => 'Weather App', 'description' => 'Create a weather app using external APIs', 'bgColor' => '#21a1c4'],
                        ['title' => 'E-commerce Store', 'description' => 'Build a shopping cart with product catalog', 'bgColor' => '#1e90ff'],
                        ['title' => 'Blog Platform', 'description' => 'Create a blog with authentication', 'bgColor' => '#4682b4']
                    ]),
                    'tools' => ['Create React App', 'React DevTools', 'Jest', 'Webpack'],
                    'platforms' => ['VS Code', 'Chrome', 'Node.js']
                ]
            ],
            [
                'title' => 'Python Programming',
                'description' => 'Learn Python from basics to advanced topics including web development and data science.',
                'image_path' => 'images/image 21.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'Python is a high-level, interpreted programming language with dynamic semantics. Its simple, easy to learn syntax emphasizes readability.',
                    'course_logo' => 'images/image 21.png',
                    'highlight' => 'Complete Python Mastery',
                    'objectives' => "Learn Python syntax and fundamentals\nUnderstand object-oriented programming\nWork with files and databases\nBuild web applications with Django/Flask\nData analysis with pandas and numpy\nCreate automation scripts\nUnderstand testing and debugging\nDeploy Python applications",
                    'course_content' => json_encode([
                        ['title' => 'Python Basics', 'content' => 'Variables >> Data Types >> Control Structures'],
                        ['title' => 'Functions', 'content' => 'Function Definition >> Parameters >> Lambda Functions'],
                        ['title' => 'Object-Oriented Programming', 'content' => 'Classes >> Objects >> Inheritance >> Polymorphism'],
                        ['title' => 'File Handling', 'content' => 'Reading Files >> Writing Files >> CSV Processing'],
                        ['title' => 'Web Development', 'content' => 'Django Framework >> Flask >> REST APIs'],
                        ['title' => 'Data Science', 'content' => 'NumPy >> Pandas >> Matplotlib >> Data Analysis']
                    ]),
                    'projects' => json_encode([
                        ['title' => 'Calculator App', 'description' => 'Build a GUI calculator using Tkinter', 'bgColor' => '#3776ab'],
                        ['title' => 'Web Scraper', 'description' => 'Create a web scraper using BeautifulSoup', 'bgColor' => '#306998'],
                        ['title' => 'Django Blog', 'description' => 'Full-featured blog with user authentication', 'bgColor' => '#092e20'],
                        ['title' => 'Data Analyzer', 'description' => 'Analyze CSV data and create visualizations', 'bgColor' => '#ffd43b']
                    ]),
                    'tools' => ['Python', 'pip', 'virtualenv', 'Django', 'Flask'],
                    'platforms' => ['PyCharm', 'VS Code', 'Jupyter Notebook']
                ]
            ],
            [
                'title' => 'Node.js Backend',
                'description' => 'Build scalable backend applications with Node.js, Express, and MongoDB.',
                'image_path' => 'images/image 1.png',
                'category' => 'coming soon',
                'content' => [
                    'about_the_course' => 'Node.js is a JavaScript runtime built on Chrome\'s V8 JavaScript engine. It allows you to build scalable network applications.',
                    'course_logo' => 'images/image 1.png',
                    'highlight' => 'Backend Development with Node.js',
                    'objectives' => "Understanding Node.js runtime\nBuilding REST APIs with Express\nDatabase integration with MongoDB\nAuthentication and authorization\nError handling and logging\nTesting Node.js applications\nDeployment and scaling\nReal-time applications with Socket.io",
                    'course_content' => json_encode([
                        ['title' => 'Node.js Fundamentals', 'content' => 'Event Loop >> Modules >> NPM'],
                        ['title' => 'Express Framework', 'content' => 'Routing >> Middleware >> Templates'],
                        ['title' => 'Database Integration', 'content' => 'MongoDB >> Mongoose >> CRUD Operations'],
                        ['title' => 'Authentication', 'content' => 'JWT >> Passport.js >> Session Management'],
                        ['title' => 'API Development', 'content' => 'REST APIs >> GraphQL >> API Documentation'],
                        ['title' => 'Testing', 'content' => 'Unit Testing >> Integration Testing >> Mocking']
                    ]),
                    'projects' => json_encode([
                        ['title' => 'REST API', 'description' => 'Build a complete REST API with authentication', 'bgColor' => '#68a063'],
                        ['title' => 'Real-time Chat', 'description' => 'Create a chat application with Socket.io', 'bgColor' => '#3c873a'],
                        ['title' => 'E-commerce Backend', 'description' => 'Backend for online store with payments', 'bgColor' => '#303030'],
                        ['title' => 'Blog API', 'description' => 'Content management system API', 'bgColor' => '#215732']
                    ]),
                    'tools' => ['Node.js', 'Express', 'MongoDB', 'Postman'],
                    'platforms' => ['VS Code', 'MongoDB Compass', 'Heroku']
                ]
            ],
            [
                'title' => 'AWS Cloud Practitioner',
                'description' => 'Learn AWS fundamentals and prepare for the AWS Certified Cloud Practitioner exam.',
                'image_path' => 'images/image 19.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'Amazon Web Services (AWS) is the world\'s most comprehensive and broadly adopted cloud platform, offering over 200 fully featured services from data centers globally.',
                    'course_logo' => 'images/image 19.png',
                    'highlight' => 'Cloud Fundamentals to Certification Ready',
                    'objectives' => "Understanding cloud computing fundamentals\nNavigating AWS Management Console effectively\nImplementing basic AWS security best practices\nManaging AWS billing and cost optimization\nDeploying and managing EC2 instances\nUnderstanding AWS global infrastructure\nWorking with AWS storage services (S3, EBS)\nConfiguring basic networking in AWS\nPreparing for AWS Cloud Practitioner certification\nUnderstanding AWS pricing models and support plans",
                    'course_content' => json_encode([
                        ['title' => 'Cloud Computing Basics', 'content' => 'Introduction >> Cloud Models >> Service Models'],
                        ['title' => 'AWS Global Infrastructure', 'content' => 'Regions >> Availability Zones >> Edge Locations'],
                        ['title' => 'IAM Security', 'content' => 'Users >> Groups >> Roles >> Policies'],
                        ['title' => 'EC2 Compute Services', 'content' => 'Instance Types >> Security Groups >> Key Pairs'],
                        ['title' => 'S3 Storage', 'content' => 'Buckets >> Objects >> Storage Classes >> Versioning'],
                        ['title' => 'VPC Networking', 'content' => 'Subnets >> Route Tables >> Internet Gateway']
                    ]),
                    'projects' => json_encode([
                        ['title' => 'Static Website Hosting', 'description' => 'Host a static website using S3 and CloudFront', 'bgColor' => '#ff9900'],
                        ['title' => 'EC2 Web Server', 'description' => 'Deploy a web application on EC2 instance', 'bgColor' => '#ff7700'],
                        ['title' => 'Database Migration', 'description' => 'Migrate on-premises database to RDS', 'bgColor' => '#ff5500'],
                        ['title' => 'Auto Scaling Setup', 'description' => 'Configure auto scaling for high availability', 'bgColor' => '#ff3300']
                    ]),
                    'tools' => ['AWS CLI', 'AWS Console', 'CloudFormation', 'CloudWatch'],
                    'platforms' => ['AWS Management Console', 'AWS CLI', 'Terraform']
                ]
            ],
            [
                'title' => 'Vue.js Mastery',
                'description' => 'Complete Vue.js course covering components, Vuex, routing and modern development practices.',
                'image_path' => 'images/image 16.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'Vue.js is a progressive JavaScript framework for building user interfaces. It is designed to be incrementally adoptable and focuses on the view layer.',
                    'course_logo' => 'images/image 16.png',
                    'highlight' => 'Progressive Framework Mastery',
                    'objectives' => "Mastering Vue.js component architecture\nImplementing reactive data binding\nManaging application state with Vuex\nCreating single-page applications with Vue Router\nBuilding reusable and maintainable components\nUnderstanding Vue.js lifecycle hooks\nImplementing form handling and validation\nOptimizing Vue.js applications for performance\nTesting Vue.js components and applications\nDeploying Vue.js applications to production",
                    'course_content' => json_encode([
                        ['title' => 'Vue.js Fundamentals', 'content' => 'Instance >> Template Syntax >> Directives'],
                        ['title' => 'Component System', 'content' => 'Component Registration >> Props >> Events'],
                        ['title' => 'Directives & Filters', 'content' => 'Built-in Directives >> Custom Directives >> Filters'],
                        ['title' => 'Vue Router', 'content' => 'Route Configuration >> Navigation >> Guards'],
                        ['title' => 'Vuex State Management', 'content' => 'State >> Mutations >> Actions >> Getters'],
                        ['title' => 'CLI & Build Tools', 'content' => 'Vue CLI >> Webpack >> Development Server']
                    ]),
                    'projects' => json_encode([
                        ['title' => 'Task Manager', 'description' => 'Build a task management app with Vue.js', 'bgColor' => '#4fc08d'],
                        ['title' => 'E-commerce Frontend', 'description' => 'Create a shopping interface with Vuex', 'bgColor' => '#35495e'],
                        ['title' => 'Real-time Chat', 'description' => 'Build a chat app with Vue and Socket.io', 'bgColor' => '#41b883'],
                        ['title' => 'Portfolio Website', 'description' => 'Create a responsive portfolio with Vue', 'bgColor' => '#2c3e50']
                    ]),
                    'tools' => ['Vue CLI', 'Vue DevTools', 'Vite', 'ESLint'],
                    'platforms' => ['VS Code', 'Chrome DevTools', 'Netlify']
                ]
            ],
            [
                'title' => 'Power BI Dashboard Creation',
                'description' => 'Create stunning business intelligence dashboards and reports with Microsoft Power BI.',
                'image_path' => 'images/image 18.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'Microsoft Power BI is a business analytics solution that lets you visualize your data and share insights across your organization, or embed them in your app or website.',
                    'course_logo' => 'images/image 18.png',
                    'highlight' => 'Business Intelligence & Data Visualization',
                    'objectives' => "Connecting to various data sources\nTransforming and cleaning data with Power Query\nCreating compelling data visualizations\nBuilding interactive dashboards and reports\nUnderstanding DAX formulas and calculations\nImplementing row-level security\nPublishing and sharing reports effectively\nCreating mobile-friendly dashboard layouts\nAutomating data refresh and updates\nIntegrating Power BI with other Microsoft tools",
                    'course_content' => json_encode([
                        ['title' => 'Power BI Basics', 'content' => 'Interface >> Data Sources >> Basic Visualizations'],
                        ['title' => 'Data Sources', 'content' => 'Excel >> SQL Server >> Web APIs >> Cloud Services'],
                        ['title' => 'Power Query', 'content' => 'Data Transformation >> Cleaning >> Merging'],
                        ['title' => 'Data Modeling', 'content' => 'Relationships >> Star Schema >> Data Types'],
                        ['title' => 'DAX Formulas', 'content' => 'Calculated Columns >> Measures >> Time Intelligence'],
                        ['title' => 'Dashboard Design', 'content' => 'Layout >> Interactivity >> Best Practices']
                    ]),
                    'projects' => json_encode([
                        ['title' => 'Sales Dashboard', 'description' => 'Create a comprehensive sales analytics dashboard', 'bgColor' => '#f2c811'],
                        ['title' => 'Financial Reports', 'description' => 'Build financial KPI reports and dashboards', 'bgColor' => '#ffb900'],
                        ['title' => 'HR Analytics', 'description' => 'Analyze employee data and create HR dashboards', 'bgColor' => '#ff8c00'],
                        ['title' => 'Marketing Analytics', 'description' => 'Track marketing campaigns and ROI', 'bgColor' => '#ff6b35']
                    ]),
                    'tools' => ['Power BI Desktop', 'Power Query', 'DAX Studio', 'Power BI Service'],
                    'platforms' => ['Power BI Desktop', 'Power BI Service', 'Excel']
                ]
            ],
            [
                'title' => 'Software Testing Automation',
                'description' => 'Learn automated testing strategies, tools, and frameworks for robust software development.',
                'image_path' => 'images/image 23.png',
                'category' => 'opened',
                'content' => [
                    'about_the_course' => 'Software testing automation involves using specialized tools and scripts to execute tests automatically, compare actual outcomes with predicted outcomes, and report the results.',
                    'course_logo' => 'images/image 23.png',
                    'highlight' => 'Automation & Quality Assurance',
                    'objectives' => "Understanding testing fundamentals and principles\nImplementing automated test frameworks\nWriting effective test cases and scripts\nUsing Selenium for web application testing\nAPI testing with Postman and REST Assured\nPerformance testing with JMeter\nContinuous integration with testing pipelines\nManaging test data and environments\nReporting and analyzing test results\nImplementing best practices for test automation",
                    'course_content' => json_encode([
                        ['title' => 'Testing Fundamentals', 'content' => 'Testing Types >> Test Levels >> Test Design'],
                        ['title' => 'Test Automation', 'content' => 'Automation Strategy >> Framework Design >> Tool Selection'],
                        ['title' => 'Selenium WebDriver', 'content' => 'Element Locators >> Actions >> Waits >> Page Object Model'],
                        ['title' => 'API Testing', 'content' => 'REST APIs >> Postman >> Newman >> REST Assured'],
                        ['title' => 'Performance Testing', 'content' => 'JMeter >> Load Testing >> Stress Testing >> Monitoring'],
                        ['title' => 'CI/CD Integration', 'content' => 'Jenkins >> GitHub Actions >> Test Reporting']
                    ]),
                    'projects' => json_encode([
                        ['title' => 'E-commerce Testing Suite', 'description' => 'Automate testing for an e-commerce website', 'bgColor' => '#0078d4'],
                        ['title' => 'API Test Framework', 'description' => 'Build a comprehensive API testing framework', 'bgColor' => '#106ebe'],
                        ['title' => 'Mobile App Testing', 'description' => 'Automate mobile application testing with Appium', 'bgColor' => '#005a9e'],
                        ['title' => 'Performance Test Suite', 'description' => 'Create load and performance testing scenarios', 'bgColor' => '#004578']
                    ]),
                    'tools' => ['Selenium', 'TestNG', 'JMeter', 'Postman', 'Jenkins'],
                    'platforms' => ['IntelliJ IDEA', 'VS Code', 'Jenkins', 'GitHub Actions']
                ]
            ]
        ];

        foreach ($courses as $courseData) {
            // Create the course
            $course = Course::create([
                'title' => $courseData['title'],
                'description' => $courseData['description'],
                'image_path' => $courseData['image_path'],
                'category' => $courseData['category']
            ]);

            // Create course content
            CourseContent::create([
                'course_id' => $course->id,
                'about_the_course' => $courseData['content']['about_the_course'],
                'course_logo' => $courseData['content']['course_logo'],
                'objectives' => $courseData['content']['objectives'],
                'course_content' => $courseData['content']['course_content'],
                'projects' => $courseData['content']['projects'],
                'tools' => $courseData['content']['tools'],
                'platforms' => $courseData['content']['platforms'],
                'highlight' => $courseData['content']['highlight']
            ]);
        }
    }
} 