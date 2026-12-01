interface RestaurantJsonLdProps {
  name: string;
  description: string;
  opensAt: string;
  closesAt: string;
}

export function RestaurantJsonLd({ name, description, opensAt, closesAt }: RestaurantJsonLdProps) {
  const jsonLd = {
    "@context": "https://schema.org",
    "@type": "Restaurant",
    name,
    description,
    servesCuisine: "Peruana",
    openingHours: `Mo-Su ${opensAt}-${closesAt}`,
    acceptsReservations: true,
  };

  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd).replace(/</g, "\\u003c") }}
    />
  );
}
