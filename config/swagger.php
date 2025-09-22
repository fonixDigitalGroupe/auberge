<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Swagger UI Configuration
    |--------------------------------------------------------------------------
    |
    | This section contains the configuration options for the Swagger UI.
    |
    */
    
    'ui' => [
        // Title to display in the document (required)
        'title' => 'API de Réservation Hôtelière - BBC Hotel',
        
        // Description of the API
        'description' => 'Documentation de l\'API pour le système de réservation de l\'hôtel BBC',
        
        // Version of the API
        'version' => '1.0.0',
        
        // The base path of the API (don't include the domain)
        'base_path' => '/api',
        
        // The default host of the API (you can override this in your .env file)
        'host' => env('APP_URL', 'http://localhost:8000'),
        
        // The schemes that are supported by the API
        'schemes' => ['http', 'https'],
        
        // The default format for the API responses
        'default_format' => 'json',
        
        // Enable or disable the "Try it out" feature
        'enable_try_it_out' => true,
        
        // Enable or disable the "Authorize" feature
        'enable_authorization' => true,
        
        // The default API key to use for authentication
        'api_key' => env('API_KEY', 'your-api-key-here'),
        
        // The default API key name (used in the Authorization header)
        'api_key_name' => 'X-API-Key',
        
        // The default API key location (header, query)
        'api_key_location' => 'header',
    ],
    
    /*
    |--------------------------------------------------------------------------
    | API Information
    |--------------------------------------------------------------------------
    |
    | This section contains general information about the API.
    |
    */
    
    'info' => [
        'description' => 'Cette API permet de gérer les réservations de l\'hôtel BBC, y compris la vérification de la disponibilité des chambres, la création de réservations, et la gestion des paiements.',
        'version' => '1.0.0',
        'title' => 'API de Réservation Hôtelière - BBC Hotel',
        'terms_of_service' => 'http://example.com/terms/',
        'contact' => [
            'email' => 'contact@bbchotel.com',
        ],
        'license' => [
            'name' => 'Propriétaire',
            'url' => 'http://www.bbchotel.com',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Servers
    |--------------------------------------------------------------------------
    |
    | This section defines the servers that host the API.
    |
    */
    
    'servers' => [
        [
            'url' => env('APP_URL', 'http://localhost:8000') . '/api',
            'description' => 'Environnement de développement local',
        ],
        [
            'url' => 'https://staging.bbchotel.com/api',
            'description' => 'Environnement de préproduction',
        ],
        [
            'url' => 'https://api.bbchotel.com/v1',
            'description' => 'Environnement de production',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Security Schemes
    |--------------------------------------------------------------------------
    |
    | This section defines the security schemes that are available for the API.
    |
    */
    
    'security_schemes' => [
        'bearerAuth' => [
            'type' => 'http',
            'scheme' => 'bearer',
            'bearerFormat' => 'JWT',
            'description' => 'Entrez le token JWT généré lors de l\'authentification avec le préfixe "Bearer "',
        ],
        'api_key' => [
            'type' => 'apiKey',
            'in' => 'header',
            'name' => 'X-API-Key',
            'description' => 'Clé API pour l\'accès aux endpoints protégés',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Tags
    |--------------------------------------------------------------------------
    |
    | This section defines the tags that are used to group the API endpoints.
    |
    */
    
    'tags' => [
        [
            'name' => 'Authentification',
            'description' => 'Endpoints pour l\'authentification et la gestion des utilisateurs',
        ],
        [
            'name' => 'Réservations',
            'description' => 'Gestion des réservations d\'hôtel',
        ],
        [
            'name' => 'Chambres',
            'description' => 'Gestion des chambres et disponibilités',
        ],
        [
            'name' => 'Paiements',
            'description' => 'Gestion des paiements et factures',
        ],
        [
            'name' => 'Utilisateurs',
            'description' => 'Gestion des comptes utilisateurs',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Default Responses
    |--------------------------------------------------------------------------
    |
    | This section defines the default responses that are used by the API.
    |
    */
    
    'default_responses' => [
        '200' => [
            'description' => 'Requête réussie',
            'content' => [
                'application/json' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => [
                                'type' => 'boolean',
                                'example' => true,
                            ],
                            'data' => [
                                'type' => 'object',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        '201' => [
            'description' => 'Ressource créée avec succès',
        ],
        '204' => [
            'description' => 'Pas de contenu (suppression réussie)',
        ],
        '400' => [
            'description' => 'Requête invalide',
            'content' => [
                'application/json' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => [
                                'type' => 'boolean',
                                'example' => false,
                            ],
                            'message' => [
                                'type' => 'string',
                                'example' => 'La requête est invalide',
                            ],
                        ],
                    ],
                ],
            ],
        ],
        '401' => [
            'description' => 'Non authentifié',
        ],
        '403' => [
            'description' => 'Accès refusé',
        ],
        '404' => [
            'description' => 'Ressource non trouvée',
        ],
        '422' => [
            'description' => 'Erreur de validation',
            'content' => [
                'application/json' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => [
                                'type' => 'boolean',
                                'example' => false,
                            ],
                            'message' => [
                                'type' => 'string',
                                'example' => 'Les données fournies sont invalides',
                            ],
                            'errors' => [
                                'type' => 'object',
                                'example' => [
                                    'email' => ['Le champ email est obligatoire'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        '429' => [
            'description' => 'Trop de requêtes',
        ],
        '500' => [
            'description' => 'Erreur serveur',
            'content' => [
                'application/json' => [
                    'schema' => [
                        'type' => 'object',
                        'properties' => [
                            'success' => [
                                'type' => 'boolean',
                                'example' => false,
                            ],
                            'message' => [
                                'type' => 'string',
                                'example' => 'Une erreur est survenue lors du traitement de votre demande',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Schemas
    |--------------------------------------------------------------------------
    |
    | This section defines the schemas that are used by the API.
    |
    */
    
    'schemas' => [
        'Room' => [
            'type' => 'object',
            'properties' => [
                'id' => [
                    'type' => 'integer',
                    'format' => 'int64',
                    'example' => 1,
                ],
                'room_type_id' => [
                    'type' => 'integer',
                    'example' => 1,
                ],
                'room_number' => [
                    'type' => 'string',
                    'example' => '101',
                ],
                'name' => [
                    'type' => 'string',
                    'example' => 'Chambre Deluxe Vue Mer',
                ],
                'description' => [
                    'type' => 'string',
                    'example' => 'Une chambre spacieuse avec vue sur la mer, équipée d\'un lit king size et d\'une salle de bain privative.',
                ],
                'price' => [
                    'type' => 'number',
                    'format' => 'float',
                    'example' => 199.99,
                ],
                'size' => [
                    'type' => 'integer',
                    'example' => 35,
                ],
                'max_occupancy' => [
                    'type' => 'integer',
                    'example' => 3,
                ],
                'has_breakfast' => [
                    'type' => 'boolean',
                    'example' => true,
                ],
                'is_smoking_allowed' => [
                    'type' => 'boolean',
                    'example' => false,
                ],
                'is_available' => [
                    'type' => 'boolean',
                    'example' => true,
                ],
                'created_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
                'updated_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
            ],
        ],
        'Booking' => [
            'type' => 'object',
            'properties' => [
                'id' => [
                    'type' => 'integer',
                    'format' => 'int64',
                    'example' => 1,
                ],
                'booking_number' => [
                    'type' => 'string',
                    'example' => 'BK-ABCD1234',
                ],
                'room_id' => [
                    'type' => 'integer',
                    'example' => 1,
                ],
                'user_id' => [
                    'type' => 'integer',
                    'nullable' => true,
                    'example' => 1,
                ],
                'check_in' => [
                    'type' => 'string',
                    'format' => 'date',
                    'example' => '2025-10-01',
                ],
                'check_out' => [
                    'type' => 'string',
                    'format' => 'date',
                    'example' => '2025-10-05',
                ],
                'adults' => [
                    'type' => 'integer',
                    'example' => 2,
                ],
                'children' => [
                    'type' => 'integer',
                    'example' => 1,
                ],
                'first_name' => [
                    'type' => 'string',
                    'example' => 'John',
                ],
                'last_name' => [
                    'type' => 'string',
                    'example' => 'Doe',
                ],
                'email' => [
                    'type' => 'string',
                    'format' => 'email',
                    'example' => 'john.doe@example.com',
                ],
                'phone' => [
                    'type' => 'string',
                    'example' => '+221771234567',
                ],
                'special_requests' => [
                    'type' => 'string',
                    'nullable' => true,
                    'example' => 'Lit bébé nécessaire',
                ],
                'base_price' => [
                    'type' => 'number',
                    'format' => 'float',
                    'example' => 199.99,
                ],
                'tax_amount' => [
                    'type' => 'number',
                    'format' => 'float',
                    'example' => 39.99,
                ],
                'total_amount' => [
                    'type' => 'number',
                    'format' => 'float',
                    'example' => 239.98,
                ],
                'payment_method' => [
                    'type' => 'string',
                    'enum' => ['credit_card', 'paypal', 'bank_transfer'],
                    'example' => 'credit_card',
                ],
                'status' => [
                    'type' => 'string',
                    'enum' => ['pending', 'confirmed', 'cancelled', 'completed', 'no_show'],
                    'example' => 'confirmed',
                ],
                'cancellation_policy' => [
                    'type' => 'string',
                    'example' => 'Annulation gratuite jusqu\'au 25/09/2025',
                ],
                'cancelled_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                    'nullable' => true,
                ],
                'cancellation_reason' => [
                    'type' => 'string',
                    'nullable' => true,
                ],
                'created_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
                'updated_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
                'room' => [
                    '$ref' => '#/components/schemas/Room',
                ],
            ],
        ],
        'Payment' => [
            'type' => 'object',
            'properties' => [
                'id' => [
                    'type' => 'integer',
                    'format' => 'int64',
                    'example' => 1,
                ],
                'booking_id' => [
                    'type' => 'integer',
                    'example' => 1,
                ],
                'transaction_id' => [
                    'type' => 'string',
                    'example' => 'txn_123456789',
                ],
                'amount' => [
                    'type' => 'number',
                    'format' => 'float',
                    'example' => 239.98,
                ],
                'currency' => [
                    'type' => 'string',
                    'example' => 'XOF',
                ],
                'payment_method' => [
                    'type' => 'string',
                    'enum' => ['credit_card', 'paypal', 'bank_transfer'],
                    'example' => 'credit_card',
                ],
                'payment_gateway' => [
                    'type' => 'string',
                    'example' => 'stripe',
                ],
                'status' => [
                    'type' => 'string',
                    'enum' => ['pending', 'authorized', 'paid', 'partially_refunded', 'refunded', 'failed', 'expired', 'canceled'],
                    'example' => 'paid',
                ],
                'paid_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                    'nullable' => true,
                ],
                'refunded_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                    'nullable' => true,
                ],
                'failure_reason' => [
                    'type' => 'string',
                    'nullable' => true,
                ],
                'created_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
                'updated_at' => [
                    'type' => 'string',
                    'format' => 'date-time',
                ],
            ],
        ],
    ],
];
