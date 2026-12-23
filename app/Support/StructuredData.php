<?php

namespace App\Support;

/**
 * schema.org JSON-LD for the homepage. Only state what the site itself shows.
 */
final class StructuredData
{
    /**
     * @return array<string, mixed>
     */
    public static function homepage(): array
    {
        $home = site_url();
        $organization = ['@id' => $home.'#organization'];
        $website = ['@id' => $home.'#website'];

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter([
                    '@type' => 'Organization',
                    ...$organization,
                    'name' => config('site.name'),
                    'url' => $home,
                    'logo' => site_url('favicon.svg'),
                    'description' => config('site.description'),
                    'email' => config('site.contact_email'),
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'contactType' => 'customer support',
                        'email' => config('site.contact_email'),
                        'url' => site_url(route('contact', [], false)),
                        'availableLanguage' => 'id',
                    ],
                    'sameAs' => config('site.same_as'),
                ]),
                [
                    '@type' => 'WebSite',
                    ...$website,
                    'name' => config('site.name'),
                    'url' => $home,
                    'inLanguage' => 'id-ID',
                    'publisher' => $organization,
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => site_url(route('articles.index', [], false)).'?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'Service',
                    '@id' => $home.'#service',
                    'name' => 'Undangan digital ExoInvite',
                    'serviceType' => 'Pembuatan undangan digital',
                    'description' => config('site.description'),
                    'url' => $home,
                    'provider' => $organization,
                    'areaServed' => ['@type' => 'Country', 'name' => 'Indonesia'],
                    'termsOfService' => site_url(route('terms', [], false)),
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $home.'#faq',
                    'isPartOf' => $website,
                    'inLanguage' => 'id-ID',
                    'mainEntity' => array_map(fn (array $faq): array => [
                        '@type' => 'Question',
                        'name' => $faq['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
                    ], HomepageContent::faqs()),
                ],
            ],
        ];
    }
}
