<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __invoke(): View
    {
        return view('index', [
            'projects' => [
                [
                    'id' => 'balitours',
                    'cat' => 'web',
                    'title' => 'Balitours',
                    'category' => 'Tourism platform',
                    'role' => 'Front-End Development · Web Security',
                    'url' => 'https://balitours.pazmelon.com',
                    'summary' => 'A web-based tourism platform showcasing Balingasag destinations and travel information through an intuitive, responsive visitor experience.',
                    'problem' => 'Visitors need a centralized, user-friendly way to explore local destinations and access practical travel information. The project also applied OWASP-based penetration testing, with our team serving as the Blue Team (Defenders) to evaluate reported vulnerabilities and strengthen the platform.',
                    'did' => 'Served primarily as a Front-End Developer, building and refining the interface, visual components, navigation, and interactive elements. Focused on usability, accessibility, and consistent responsive layouts. As part of the Blue Team (Defenders), reviewed, validated, and analyzed reported penetration-testing findings and helped implement security improvements.',
                    'result' => 'Delivered a functional tourism platform for exploring Balingasag while contributing to stronger defensive security. The project provided practical experience in front-end engineering, collaborative development, web application security, and vulnerability remediation.',
                    'tools' => ['Tourism website', 'Destination discovery', 'Travel information'],
                    'stack' => ['Laravel', 'React', 'JavaScript', 'Tailwind CSS'],
                    'media' => [
                        [
                            'type' => 'image',
                            'src' => asset('images/Balitours/landing page.PNG'),
                            'alt' => 'Balitours landing page',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/Balitours/Section 1.PNG'),
                            'alt' => 'Balitours Balingasag overview section',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/Balitours/section 2.PNG'),
                            'alt' => 'Balitours attractions and travel information section',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/Balitours/section 3.PNG'),
                            'alt' => 'Balitours assistance and footer section',
                        ],
                    ],
                ],
                [
                    'id' => 'animal-bite',
                    'cat' => 'sys',
                    'title' => 'Animal Bite Treatment Center Management System',
                    'category' => 'Healthcare information system',
                    'role' => 'System analysis · Front-end development',
                    'summary' => 'A client-centered healthcare system designed around an Animal Bite Treatment Center’s real workflow for managing patient records, treatment details, and follow-up visits.',
                    'problem' => 'The center needed a practical, organized way to manage patient information and treatment processes. Requirements and features were shaped around its actual operational needs.',
                    'did' => 'Served as the System Analyst and Front-End Developer, participating in requirements gathering and workflow analysis, translating client needs into functional specifications, and helping develop an accessible interface. The system organizes case and treatment workflows and incorporates geospatial mapping and SMS integration. I prioritized functionality based on actual client needs rather than adding features solely for technical complexity.',
                    'result' => 'The project demonstrated how client collaboration and system analysis can turn operational challenges into practical software. It received Best Capstone Project recognition for addressing the client’s actual problems, while I received the Best System Analyst award for analyzing requirements and translating client needs into appropriate system functionality.',
                    'tools' => ['Client-centered analysis', 'Healthcare case management', 'Geospatial mapping', 'SMS communication'],
                    'stack' => ['Next.js', 'Tailwind CSS', 'Geospatial Mapping', 'SMS Integration'],
                    'media' => [],
                ],
                [
                    'id' => 'ems-hardware',
                    'cat' => 'sys',
                    'title' => 'EMS Hardware',
                    'category' => 'Hardware management',
                    'role' => 'System development',
                    'summary' => 'A hardware-focused EMS project.',
                    'problem' => 'Hardware information and status need to be easy to keep track of.',
                    'did' => 'Created a focused project experience for viewing hardware information.',
                    'result' => 'Hardware details are easier to find and review.',
                    'tools' => ['Hardware', 'Records', 'Web application'],
                    'stack' => [],
                    'media' => [],
                ],
                [
                    'id' => 'jhs-grading-portal',
                    'cat' => 'web',
                    'title' => 'JHS Grading Portal',
                    'category' => 'Education portal',
                    'role' => 'Portal development',
                    'summary' => 'A grading portal for junior high school records.',
                    'problem' => 'Grade information needs a clear, organized place for teachers and students.',
                    'did' => 'Designed a portal focused on entering and reviewing school grading information.',
                    'result' => 'School grade records can be reviewed in one organized portal.',
                    'tools' => ['Grade records', 'School portal', 'Web application'],
                    'stack' => [],
                    'media' => [],
                ],
            ],
            'awards' => [
                // Add certificate images under public/images/certificates and list each one here.
                // [
                //     'title' => 'Certificate title',
                //     'issuer' => 'Issuing organization',
                //     'date' => '2025',
                //     'description' => 'Full description of the award or certificate.',
                //     'image' => 'images/certificates/certificate.jpg',
                // ],
            ],
        ]);
    }
}
