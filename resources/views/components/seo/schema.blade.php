@php
$schemas = [
    // Organization Schema
    [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        '@id' => 'https://gita.tomohon.go.id/#organization',
        'name' => 'GITA - Geographic Investment Tourism Analytics',
        'alternateName' => 'GITA',
        'url' => 'https://gita.tomohon.go.id',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('images/logo.png'),
            'width' => 512,
            'height' => 512,
        ],
        'description' => 'Platform WebGIS untuk analisis potensi investasi pariwisata Kota Tomohon menggunakan K-Means Clustering.',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Taman Celebes No. 1',
            'addressLocality' => 'Tomohon',
            'addressRegion' => 'Sulawesi Utara',
            'postalCode' => '95442',
            'addressCountry' => 'ID',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+62-431-321-001',
            'email' => 'info@gita.tomohon.go.id',
            'contactType' => 'customer service',
            'availableLanguage' => 'Indonesian',
            'areaServed' => 'ID',
        ],
        'sameAs' => [
            'https://twitter.com/gita_tomohon',
            'https://linkedin.com/company/gita_tomohon',
            'https://instagram.com/gita_tomohon',
        ],
    ],
    // WebSite Schema
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => 'https://gita.tomohon.go.id/#website',
        'url' => 'https://gita.tomohon.go.id',
        'name' => 'GITA - Geographic Investment Tourism Analytics',
        'alternateName' => 'Platform Analisis Investasi Pariwisata Tomohon',
        'description' => 'Platform WebGIS untuk analisis potensi investasi pariwisata Kota Tomohon menggunakan K-Means Clustering.',
        'publisher' => [
            '@id' => 'https://gita.tomohon.go.id/#organization',
        ],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => 'https://gita.tomohon.go.id/webgis?q={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
        'inLanguage' => 'id-ID',
    ],
    // WebApplication Schema
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebApplication',
        '@id' => 'https://gita.tomohon.go.id/#webapp',
        'name' => 'GITA WebGIS',
        'alternateName' => 'Geographic Investment Tourism Analytics WebGIS',
        'url' => 'https://gita.tomohon.go.id/webgis',
        'description' => 'Interactive WebGIS platform for tourism investment analysis in Tomohon City using K-Means Clustering.',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Web Browser',
        'permissions' => 'location',
        'offers' => [
            '@type' => 'Offer',
            'price' => '0',
            'priceCurrency' => 'IDR',
            'priceValidUntil' => '2030-12-31',
        ],
        'browserRequirements' => 'Requires JavaScript and modern web browser',
        'softwareVersion' => '1.0.0',
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.8',
            'ratingCount' => '156',
            'bestRating' => '5',
            'worstRating' => '1',
        ],
    ],
    // Software Application Schema
    [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        '@id' => 'https://gita.tomohon.go.id/#software',
        'name' => 'GITA K-Means Clustering Engine',
        'description' => 'K-Means++ Clustering algorithm for tourism investment potential analysis.',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Web-based',
        'programmingLanguage' => 'PHP 8.3',
        'author' => [
            '@id' => 'https://gita.tomohon.go.id/#organization',
        ],
    ],
];
@endphp

@foreach($schemas as $schema)
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endforeach
