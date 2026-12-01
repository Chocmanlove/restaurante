import { siteConfig } from "@/core/config/site.config";
import { FeaturedDishes } from "../components/featured-dishes";
import { Hero } from "../components/hero";
import { RestaurantJsonLd } from "../components/restaurant-json-ld";
import { StoryTeaser } from "../components/story-teaser";
import { VisitUs } from "../components/visit-us";
import { getFeaturedDishes } from "../services/featured-dishes.service";

export function HomePage() {
  const { name, description, opensAt, closesAt, shifts, address, phone, foundedIn, routes } = siteConfig;

  return (
    <>
      <RestaurantJsonLd name={name} description={description} opensAt={opensAt} closesAt={closesAt} />
      <Hero bookingHref={routes.booking} menuHref={routes.menu} foundedIn={foundedIn} />
      <FeaturedDishes dishes={getFeaturedDishes()} menuHref={routes.menu} />
      <StoryTeaser foundedIn={foundedIn} aboutHref={routes.about} careersHref={routes.careers} />
      <VisitUs opensAt={opensAt} closesAt={closesAt} shifts={shifts} address={address} phone={phone} />
    </>
  );
}
