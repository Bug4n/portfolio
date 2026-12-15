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
                    'role' => 'Website development',
                    'url' => 'https://balitours.pazmelon.com',
                    'summary' => 'A tourism website showcasing Balingasag destinations, heritage, culture, and visitor information.',
                    'problem' => 'Travelers need a clear place to explore local attractions and plan a visit.',
                    'did' => 'Brought destinations, local highlights, and trip-planning information together in one website.',
                    'result' => 'Visitors can explore Balingasag and find useful travel details in one place.',
                    'tools' => ['Tourism website', 'Destination discovery', 'Travel information'],
                    'stack' => ['Laravel', 'PHP', 'MySQL', 'JavaScript'],
                    'media' => [
                        [
                            'type' => 'image',
                            'src' => asset('images/projects/balitours/heritage-1.jpg'),
                            'alt' => 'Balingasag heritage landmark',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/projects/balitours/heritage-2.jpg'),
                            'alt' => 'Spanish-era architecture in Balingasag',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/projects/balitours/heritage-3.jpg'),
                            'alt' => 'Historic town center',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/projects/balitours/heritage-4.jpg'),
                            'alt' => 'Balingasag cultural heritage',
                        ],
                        [
                            'type' => 'image',
                            'src' => asset('images/projects/balitours/heritage-5.jpg'),
                            'alt' => 'Balingasag community and culture',
                        ],
                    ],
                ],
                [
                    'id' => 'animal-bite',
                    'cat' => 'sys',
                    'title' => 'Animal Bite System',
                    'category' => 'Healthcare system',
                    'role' => 'System development',
                    'summary' => 'A web system for organizing animal-bite case and treatment records.',
                    'problem' => 'Case details and treatment follow-ups need to stay organized.',
                    'did' => 'Organized the workflow around case records, treatment details, and follow-up visits.',
                    'result' => 'Case and follow-up information is easier to review.',
                    'tools' => ['Case records', 'Treatment follow-up', 'Web application'],
                    'stack' => [],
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
