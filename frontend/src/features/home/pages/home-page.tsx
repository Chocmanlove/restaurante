import { siteConfig } from "@/core/config/site.config";
import { FeaturedDishesLoader } from "../components/featured-dishes-loader";
import { Hero } from "../components/hero";
import { SitePhotoCredits } from "../components/site-photo";
import { RestaurantJsonLd } from "../components/restaurant-json-ld";
import { StoryTeaser } from "../components/story-teaser";
import { VisitUs } from "../components/visit-us";

export function HomePage() {
  const { name, description, opensAt, closesAt, shifts, foundedIn, routes } = siteConfig;

  return (
    <>
      <RestaurantJsonLd name={name} description={description} opensAt={opensAt} closesAt={closesAt} />
      <Hero bookingHref={routes.booking} menuHref={routes.menu} foundedIn={foundedIn} />
      <FeaturedDishesLoader menuHref={routes.menu} />
      <StoryTeaser foundedIn={foundedIn} aboutHref={routes.about} careersHref={routes.careers} />
      <VisitUs opensAt={opensAt} closesAt={closesAt} shifts={shifts} />
      <SitePhotoCredits />
    </>
  );
}
