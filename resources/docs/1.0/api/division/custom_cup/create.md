# API Docs

At [Binary Torch](https://binarytorch.com.my/) we use LaRecipe internally to write docs for our products/services and share the access with our developers. Here is an example of writing API docs in a nice human-readable way.

---
<a name=""></a>
## Custom cup create

Here you may add extra information about the section.

### Endpoint

|Method|URI|Headers|
|:-|:-|:-|
|GET|`api/leagues/5/custom/cups/create`|`Bearer Token`|

### URL Params

> {info} 5 will be league id in URL.

### Response

> {success} Success Response

Code `200`

Content

```json
{
    "teams": [
        {
            "id": 6,
            "name": "Ben's Novice Team",
            "manager_id": 33,
            "crest_id": 1,
            "pitch_id": 2,
            "is_approved": true,
            "uuid": "abea4eaf-061a-4933-9b4b-17fc89b1a5c8",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 9.3,
            "consumer": {
                "id": 33,
                "user_id": 48,
                "dob": {
                    "date": "1975-01-01 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": null,
                "town": "Test Town",
                "county": null,
                "post_code": "AB1 2CD",
                "country": "UK",
                "telephone": null,
                "country_code": null,
                "favourite_club": null,
                "introduction": null,
                "has_games_news": true,
                "has_fl_marketing": true,
                "has_third_parities": true,
                "user": {
                    "id": 48,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person1@example.test",
                    "username": "bgrout",
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-26 07:35:04.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 7,
            "name": "Richard's Novice Team",
            "manager_id": 34,
            "crest_id": 4,
            "pitch_id": 2,
            "is_approved": true,
            "uuid": "31d8be6d-d8ac-45c3-8fbf-83e33d3934fc",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/4/conversions/f1c3bc250734b585601a62f11e78ea2e-thumb.jpg",
            "remaining_budget": 7.1,
            "consumer": {
                "id": 34,
                "user_id": 49,
                "dob": {
                    "date": "1970-01-02 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Test Town",
                "county": "",
                "post_code": "AB1 2CD",
                "country": "UK",
                "telephone": "",
                "country_code": "",
                "favourite_club": "",
                "introduction": "",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 49,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person2@example.test",
                    "username": "rstenson",
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-26 09:57:31.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 8,
            "name": "Johan's Novice Team",
            "manager_id": 35,
            "crest_id": 1,
            "pitch_id": 2,
            "is_approved": true,
            "uuid": "190e5618-f62e-4660-b8fa-a83f69267655",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 3.8,
            "consumer": {
                "id": 35,
                "user_id": 50,
                "dob": {
                    "date": "1970-01-03 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Test Town",
                "county": "",
                "post_code": "AB1 2CD",
                "country": "UK",
                "telephone": "",
                "country_code": "",
                "favourite_club": "",
                "introduction": "",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 50,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person3@example.test",
                    "username": "jhaynes",
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-26 08:58:52.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 9,
            "name": "Stuart's Novice Team",
            "manager_id": 38,
            "crest_id": 3,
            "pitch_id": 2,
            "is_approved": true,
            "uuid": "1f3402e6-8c5a-4660-9529-ff22c2de5479",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/3/conversions/201dee3f1714ba211d43fea6d0f529cb-thumb.jpg",
            "remaining_budget": 2.4,
            "consumer": {
                "id": 38,
                "user_id": 53,
                "dob": {
                    "date": "1970-01-05 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Test Town",
                "county": "",
                "post_code": "AB1 2CD",
                "country": "UK",
                "telephone": "",
                "country_code": "",
                "favourite_club": "",
                "introduction": "",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 53,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person4@example.test",
                    "username": "stuartwalsh",
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-19 11:10:52.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 10,
            "name": "Matt's Novice Team",
            "manager_id": 37,
            "crest_id": 4,
            "pitch_id": 2,
            "is_approved": true,
            "uuid": "be9124cd-7cbb-48f6-ba6c-0591e2642aac",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/4/conversions/f1c3bc250734b585601a62f11e78ea2e-thumb.jpg",
            "remaining_budget": 4.2,
            "consumer": {
                "id": 37,
                "user_id": 52,
                "dob": {
                    "date": "1970-01-05 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Test Town",
                "county": "",
                "post_code": "AB1 2CD",
                "country": "UK",
                "telephone": "",
                "country_code": "",
                "favourite_club": "",
                "introduction": "",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 52,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person5@example.test",
                    "username": "msims",
                    "status": "Active",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 21,
            "name": "Laurie Bizarre Butchers",
            "manager_id": 4,
            "crest_id": 3,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "12911d31-44aa-49e0-9fb1-9c7424cdb52d",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/3/conversions/201dee3f1714ba211d43fea6d0f529cb-thumb.jpg",
            "remaining_budget": 6.2,
            "consumer": {
                "id": 4,
                "user_id": 4,
                "dob": {
                    "date": "2004-12-03 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Suzannefort",
                "county": "British Virgin Islands",
                "post_code": "AB1 2CD",
                "country": "Hungary",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "Why, it fills the whole cause, and condemn you to get through the wood. 'If it had made. 'He took me for asking!.",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 4,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "upfannerstill@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 22,
            "name": "Kallie Bizarre Butchers",
            "manager_id": 25,
            "crest_id": 3,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "9235501a-f1fb-40a3-9be2-4b2eb0fac9d8",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/3/conversions/201dee3f1714ba211d43fea6d0f529cb-thumb.jpg",
            "remaining_budget": 8.7,
            "consumer": {
                "id": 25,
                "user_id": 25,
                "dob": {
                    "date": "1980-02-23 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "North Nathanial",
                "county": "Palau",
                "post_code": "AB1 2CD",
                "country": "American Samoa",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "Mock Turtle angrily: 'really you are painting those roses?' Five and Seven said nothing, but looked at poor Alice, who had been running half an hour or so, and were quite silent, and looked into its eyes again, to see the earth takes twenty-four hours to.",
                "has_games_news": true,
                "has_fl_marketing": true,
                "has_third_parities": true,
                "user": {
                    "id": 25,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "april53@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 23,
            "name": "Sonny Enchanting Gang",
            "manager_id": 27,
            "crest_id": 2,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "98a00511-214b-469a-a8bb-6a82d3650f5e",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/2/conversions/c26f9e293a619d93c4c6006858a12dfb-thumb.jpg",
            "remaining_budget": 6.4,
            "consumer": {
                "id": 27,
                "user_id": 27,
                "dob": {
                    "date": "2018-01-26 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Port Camdenburgh",
                "county": "Malawi",
                "post_code": "AB1 2CD",
                "country": "Svalbard & Jan Mayen Islands",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "Queen.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 27,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "jerde.hazle@example.com",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 24,
            "name": "Brennan Clowns",
            "manager_id": 29,
            "crest_id": 1,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "78fdcc31-1ae9-46d4-9b9c-50ba26eaac5c",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 6.2,
            "consumer": {
                "id": 29,
                "user_id": 29,
                "dob": {
                    "date": "1976-11-06 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Howellmouth",
                "county": "Bulgaria",
                "post_code": "AB1 2CD",
                "country": "Lithuania",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Arsenal",
                "introduction": "Mind now!' The poor little thing howled so, that Alice said; 'there's a large crowd collected round it: there was mouth enough for it flashed across.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 29,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "vida.powlowski@example.net",
                    "username": null,
                    "status": "Active",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 25,
            "name": "Janiya Slayers",
            "manager_id": 3,
            "crest_id": 4,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "6d816320-fcd5-4526-92e5-5195d8b523a7",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/4/conversions/f1c3bc250734b585601a62f11e78ea2e-thumb.jpg",
            "remaining_budget": 3.7,
            "consumer": {
                "id": 3,
                "user_id": 3,
                "dob": {
                    "date": "1976-12-02 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Myraburgh",
                "county": "Bouvet Island (Bouvetoya)",
                "post_code": "AB1 2CD",
                "country": "Mozambique",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Manchester United",
                "introduction": "Alice. 'Now we shall get on better.' 'I'd rather finish my tea,' said the Queen. An.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 3,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "dayna57@example.org",
                    "username": null,
                    "status": "Active",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 26,
            "name": "Itzel Rag Gentlemen",
            "manager_id": 31,
            "crest_id": 2,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "37330c67-b399-485c-aaeb-f79cc7c622fa",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/2/conversions/c26f9e293a619d93c4c6006858a12dfb-thumb.jpg",
            "remaining_budget": 8.4,
            "consumer": {
                "id": 31,
                "user_id": 31,
                "dob": {
                    "date": "1999-06-11 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "North Keaganstad",
                "county": "Sweden",
                "post_code": "AB1 2CD",
                "country": "Afghanistan",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "I am to see it written up somewhere.' Down, down, down. Would the fall NEVER come to an end! 'I wonder how many hours a day is very.",
                "has_games_news": true,
                "has_fl_marketing": true,
                "has_third_parities": true,
                "user": {
                    "id": 31,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "elizabeth.bernhard@example.com",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 27,
            "name": "Manley Slayers",
            "manager_id": 5,
            "crest_id": 2,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "53b85dd0-3f65-431e-9cf0-b3e05ed1ea72",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/2/conversions/c26f9e293a619d93c4c6006858a12dfb-thumb.jpg",
            "remaining_budget": 8.2,
            "consumer": {
                "id": 5,
                "user_id": 5,
                "dob": {
                    "date": "2000-05-05 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "East Louveniabury",
                "county": "Lebanon",
                "post_code": "AB1 2CD",
                "country": "Burkina Faso",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Arsenal",
                "introduction": "King, rubbing his hands; 'so now let the Dormouse crossed the court, arm-in-arm with the Duchess, 'and that's why. Pig!' She said this she looked down into its eyes by this time).",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 5,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "moen.chase@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 28,
            "name": "Icie Team",
            "manager_id": 24,
            "crest_id": 2,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "b0d37a92-d78f-4bbb-bfc5-9b57a8a189aa",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/2/conversions/c26f9e293a619d93c4c6006858a12dfb-thumb.jpg",
            "remaining_budget": 5.6,
            "consumer": {
                "id": 24,
                "user_id": 24,
                "dob": {
                    "date": "2002-06-07 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "West Camillaburgh",
                "county": "Brunei Darussalam",
                "post_code": "AB1 2CD",
                "country": "South Africa",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Arsenal",
                "introduction": "I think.' And she went on, 'that they'd let Dinah stop in the distance would take the hint; but the tops of the hall: in fact she was.",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 24,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "johnson.anibal@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 61,
            "name": "Maynard FC",
            "manager_id": 12,
            "crest_id": 1,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "3e1b4653-aeba-42aa-bc08-44ab387238aa",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 2.3,
            "consumer": {
                "id": 12,
                "user_id": 12,
                "dob": {
                    "date": "1985-11-08 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "North Beulah",
                "county": "Italy",
                "post_code": "AB1 2CD",
                "country": "British Indian Ocean Territory (Chagos Archipelago)",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Chelsea FC",
                "introduction": "However, she got into a pig, and she felt certain it must be what he did not see anything that had fallen into it: there was enough of me left to make ONE respectable person!' Soon her eye fell upon a little animal (she couldn't guess of what sort it.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 12,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "jed37@example.net",
                    "username": null,
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-20 10:12:07.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 62,
            "name": "Lavon Sharpshooters",
            "manager_id": 2,
            "crest_id": 2,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "64ecac98-1dae-46a0-9f60-7efb6e2de09b",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/2/conversions/c26f9e293a619d93c4c6006858a12dfb-thumb.jpg",
            "remaining_budget": 8.3,
            "consumer": {
                "id": 2,
                "user_id": 2,
                "dob": {
                    "date": "2006-09-20 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "North Aiyanatown",
                "county": "Cocos (Keeling) Islands",
                "post_code": "AB1 2CD",
                "country": "Marshall Islands",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Chelsea FC",
                "introduction": "As they walked off together. Alice was not otherwise than what you would have appeared to them to sell,' the Hatter said, tossing his head contemptuously. 'I dare say there may be different,'.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 2,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person6@example.test",
                    "username": null,
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-26 07:32:09.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 63,
            "name": "Margaret Scintillating Assassins",
            "manager_id": 16,
            "crest_id": 2,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "20ecd81c-c69d-46ee-abc2-6858bcd78106",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/2/conversions/c26f9e293a619d93c4c6006858a12dfb-thumb.jpg",
            "remaining_budget": 5.9,
            "consumer": {
                "id": 16,
                "user_id": 16,
                "dob": {
                    "date": "2018-05-06 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "South Evan",
                "county": "Singapore",
                "post_code": "AB1 2CD",
                "country": "South Georgia and the South Sandwich Islands",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Chelsea FC",
                "introduction": "Alice soon came upon a little sharp bark just over her head through the wood. 'If it had lost something; and she felt very glad to get through was more than three.' 'Your hair wants cutting,' said the Mouse. '--I proceed. \"Edwin and Morcar, the earls of Mercia and Northumbria, declared.",
                "has_games_news": true,
                "has_fl_marketing": true,
                "has_third_parities": false,
                "user": {
                    "id": 16,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "jackson.swaniawski@example.org",
                    "username": null,
                    "status": "Active",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 64,
            "name": "Catalina Scoreless Hyenas",
            "manager_id": 26,
            "crest_id": 4,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "62c4d8fa-ca13-4606-ad81-b5c8dec50918",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/4/conversions/f1c3bc250734b585601a62f11e78ea2e-thumb.jpg",
            "remaining_budget": 6.7,
            "consumer": {
                "id": 26,
                "user_id": 26,
                "dob": {
                    "date": "2015-03-13 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Rauchester",
                "county": "Niger",
                "post_code": "AB1 2CD",
                "country": "Madagascar",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "RED rose-tree, and we put a white one in by mistake; and if the Mock Turtle, 'they--you've seen them, of course?' 'Yes,' said Alice very meekly: 'I'm growing.' 'You've no right to think,' said Alice indignantly, and she grew.",
                "has_games_news": true,
                "has_fl_marketing": true,
                "has_third_parities": true,
                "user": {
                    "id": 26,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "adams.barrett@example.org",
                    "username": null,
                    "status": "Active",
                    "last_login_at": {
                        "date": "2019-03-20 04:03:23.000000",
                        "timezone_type": 3,
                        "timezone": "UTC"
                    }
                }
            }
        },
        {
            "id": 65,
            "name": "Serenity Bizarre Butchers",
            "manager_id": 6,
            "crest_id": 3,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "1abcc100-35ad-44ed-ae6a-25f24caeb87d",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/3/conversions/201dee3f1714ba211d43fea6d0f529cb-thumb.jpg",
            "remaining_budget": 2.3,
            "consumer": {
                "id": 6,
                "user_id": 6,
                "dob": {
                    "date": "2008-08-29 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Port Delores",
                "county": "Oman",
                "post_code": "AB1 2CD",
                "country": "Indonesia",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Chelsea FC",
                "introduction": "At last the Gryphon replied rather impatiently: 'any shrimp could have been changed in the way out of breath, and till the Pigeon the opportunity of adding, 'You're looking for them, but they began moving about again, and went on just as she swam about, trying.",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 6,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "rhiannon14@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 66,
            "name": "Troy Elephants",
            "manager_id": 27,
            "crest_id": 1,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "e9cb5dde-53e2-4bc9-85c9-c82584b4ab14",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 8.3,
            "consumer": {
                "id": 27,
                "user_id": 27,
                "dob": {
                    "date": "2018-01-26 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Port Camdenburgh",
                "county": "Malawi",
                "post_code": "AB1 2CD",
                "country": "Svalbard & Jan Mayen Islands",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "Queen.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 27,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "jerde.hazle@example.com",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 67,
            "name": "Claudine Royals",
            "manager_id": 7,
            "crest_id": 4,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "70f32d08-d17e-41ad-95da-fb0a017e0899",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/4/conversions/f1c3bc250734b585601a62f11e78ea2e-thumb.jpg",
            "remaining_budget": 9.1,
            "consumer": {
                "id": 7,
                "user_id": 7,
                "dob": {
                    "date": "2015-05-23 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "New Laurineville",
                "county": "Samoa",
                "post_code": "AB1 2CD",
                "country": "India",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Manchester United",
                "introduction": "Why, I haven't had a little before she found she had made out what it was labelled 'ORANGE MARMALADE', but to get dry again: they had to fall a long breath, and said 'No, never') '--so you can find them.' As she said to Alice, and looking anxiously about her.",
                "has_games_news": false,
                "has_fl_marketing": true,
                "has_third_parities": true,
                "user": {
                    "id": 7,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "wrenner@example.com",
                    "username": null,
                    "status": "Active",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 68,
            "name": "Javonte Paper Porcupines",
            "manager_id": 4,
            "crest_id": 3,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "086506a2-5a44-4801-9266-4abecd914129",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/3/conversions/201dee3f1714ba211d43fea6d0f529cb-thumb.jpg",
            "remaining_budget": 9.7,
            "consumer": {
                "id": 4,
                "user_id": 4,
                "dob": {
                    "date": "2004-12-03 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Suzannefort",
                "county": "British Virgin Islands",
                "post_code": "AB1 2CD",
                "country": "Hungary",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "Why, it fills the whole cause, and condemn you to get through the wood. 'If it had made. 'He took me for asking!.",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 4,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "upfannerstill@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 69,
            "name": "Margarita Enchanting Gang",
            "manager_id": 10,
            "crest_id": 1,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "02adabb9-a0d0-467c-b677-4f480d09929a",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 2.4,
            "consumer": {
                "id": 10,
                "user_id": 10,
                "dob": {
                    "date": "1981-04-25 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Dewayneville",
                "county": "Palau",
                "post_code": "AB1 2CD",
                "country": "Djibouti",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Arsenal",
                "introduction": "Alice; 'all I know all the rest, Between yourself and me.' 'That's the.",
                "has_games_news": true,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 10,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "schiller.lela@example.com",
                    "username": null,
                    "status": "Active",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 70,
            "name": "Josie Scoreless Hyenas",
            "manager_id": 24,
            "crest_id": 3,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "6945c21d-9d54-47d6-998c-927d18b28628",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/3/conversions/201dee3f1714ba211d43fea6d0f529cb-thumb.jpg",
            "remaining_budget": 2.1,
            "consumer": {
                "id": 24,
                "user_id": 24,
                "dob": {
                    "date": "2002-06-07 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "West Camillaburgh",
                "county": "Brunei Darussalam",
                "post_code": "AB1 2CD",
                "country": "South Africa",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Arsenal",
                "introduction": "I think.' And she went on, 'that they'd let Dinah stop in the distance would take the hint; but the tops of the hall: in fact she was.",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": true,
                "user": {
                    "id": 24,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "johnson.anibal@example.net",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 71,
            "name": "Bria Enchanting Gang",
            "manager_id": 1,
            "crest_id": 1,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "b0c5a6dd-5aa8-4110-9758-a88047c5cbe7",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/1/conversions/319e519037cb5a21ec7da6c4c600f8e1-thumb.jpg",
            "remaining_budget": 9.2,
            "consumer": {
                "id": 1,
                "user_id": 1,
                "dob": {
                    "date": "1977-05-24 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "Spencertown",
                "county": "Israel",
                "post_code": "AB1 2CD",
                "country": "Faroe Islands",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "Alice; 'you needn't be so proud as all that.' 'Well.",
                "has_games_news": false,
                "has_fl_marketing": false,
                "has_third_parities": false,
                "user": {
                    "id": 1,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "person7@example.test",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        },
        {
            "id": 72,
            "name": "Tony Rag Gentlemen",
            "manager_id": 13,
            "crest_id": 4,
            "pitch_id": null,
            "is_approved": true,
            "uuid": "6b27c3e2-1b3d-4487-922b-ff7e76e9a05e",
            "crest_url": "https://fantasyleague-dev.s3.amazonaws.com/4/conversions/f1c3bc250734b585601a62f11e78ea2e-thumb.jpg",
            "remaining_budget": 6,
            "consumer": {
                "id": 13,
                "user_id": 13,
                "dob": {
                    "date": "1987-08-05 00:00:00.000000",
                    "timezone_type": 3,
                    "timezone": "UTC"
                },
                "address_1": "1 Example Street",
                "address_2": "",
                "town": "South Darrelton",
                "county": "Lesotho",
                "post_code": "AB1 2CD",
                "country": "Svalbard & Jan Mayen Islands",
                "telephone": "07000000000",
                "country_code": "+41",
                "favourite_club": "Liverpool",
                "introduction": "You gave us three or more; They all sat down at her with large.",
                "has_games_news": false,
                "has_fl_marketing": true,
                "has_third_parities": true,
                "user": {
                    "id": 13,
                    "first_name": "Person",
                    "last_name": "Example",
                    "email": "ottilie.lindgren@example.com",
                    "username": null,
                    "status": "Suspended",
                    "last_login_at": null
                }
            }
        }
    ],
    "gameweeks": [
        {
            "id": 1,
            "number": "1",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-08-07 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-08-14 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 2,
            "number": "2",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-08-14 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-08-21 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 3,
            "number": "3",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-08-21 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-08-28 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 4,
            "number": "4",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-08-28 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-09-04 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 5,
            "number": "5",
            "is_valid_cup_round": false,
            "start": {
                "date": "2018-09-04 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-09-11 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 6,
            "number": "6",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-09-11 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-09-18 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 7,
            "number": "7",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-09-18 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-09-25 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 8,
            "number": "8",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-09-25 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-10-02 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 9,
            "number": "9",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-10-02 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-11-09 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 10,
            "number": "10",
            "is_valid_cup_round": false,
            "start": {
                "date": "2018-10-09 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-10-16 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 11,
            "number": "11",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-10-16 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-10-23 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 12,
            "number": "12",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-10-23 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-10-30 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 13,
            "number": "13",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-10-30 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-11-06 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 14,
            "number": "14",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-11-06 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-11-13 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 15,
            "number": "15",
            "is_valid_cup_round": false,
            "start": {
                "date": "2018-11-13 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-11-20 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 16,
            "number": "16",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-11-20 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-11-27 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 17,
            "number": "17",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-11-27 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-12-04 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 18,
            "number": "18",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-12-04 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-12-11 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 19,
            "number": "19",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-12-11 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-12-18 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 20,
            "number": "20",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-12-18 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2018-12-25 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 21,
            "number": "21",
            "is_valid_cup_round": true,
            "start": {
                "date": "2018-12-25 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-01-01 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 22,
            "number": "22",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-01-01 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-01-08 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 23,
            "number": "23",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-01-08 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-01-15 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 24,
            "number": "24",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-01-15 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-01-22 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 25,
            "number": "25",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-01-22 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-01-29 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 26,
            "number": "26",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-01-29 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-02-05 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 27,
            "number": "27",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-02-05 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-02-12 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 28,
            "number": "28",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-02-12 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-02-19 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 29,
            "number": "29",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-02-19 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-02-26 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 30,
            "number": "30",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-02-26 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-03-05 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 31,
            "number": "31",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-03-05 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-03-12 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 32,
            "number": "32",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-03-12 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-03-19 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 33,
            "number": "33",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-03-19 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-03-26 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 34,
            "number": "34",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-03-26 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-04-02 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 35,
            "number": "35",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-04-02 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-04-09 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 36,
            "number": "36",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-04-09 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-04-16 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 37,
            "number": "37",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-04-16 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-04-23 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 38,
            "number": "38",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-04-23 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-04-30 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 39,
            "number": "39",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-04-30 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-04-07 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 40,
            "number": "40",
            "is_valid_cup_round": true,
            "start": {
                "date": "2019-04-07 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-05-14 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        },
        {
            "id": 41,
            "number": "41",
            "is_valid_cup_round": false,
            "start": {
                "date": "2019-05-14 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            },
            "end": {
                "date": "2019-09-01 00:00:00.000000",
                "timezone_type": 3,
                "timezone": "UTC"
            }
        }
    ]
}
```
