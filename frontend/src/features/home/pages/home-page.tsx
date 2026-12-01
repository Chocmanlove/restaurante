import { siteConfig } from "@/core/config/site.config";
import { FeaturedDishes } from "../components/featured-dishes";
import { Hero } from "../components/hero";
import { RestaurantJsonLd } from "../components/restaurant-json-ld";
import { VisitUs } from "../components/visit-us";
import { getFeaturedDishes } from "../services/featured-dishes.service";

export function HomePage() {
  const { name, description, opensAt, closesAt, shifts, address, phone, routes } = siteConfig;

  return (
    <>
      <RestaurantJsonLd
        name={name}
        description={description}
        opensAt={opensAt}
        closesAt={closesAt}
      />
      <Hero bookingHref={routes.booking} />
      <FeaturedDishes dishes={getFeaturedDishes()} menuHref={routes.menu} />
      <VisitUs
        opensAt={opensAt}
        closesAt={closesAt}
        shifts={shifts}
        address={address}
        phone={phone}
      />
    </>
  );
}
