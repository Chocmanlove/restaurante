import { Suspense } from "react";
import { siteConfig } from "@/core/config/site.config";
import { FeaturedDishes } from "../components/featured-dishes";
import { Hero } from "../components/hero";
import { SitePhotoCredits } from "../components/site-photo";
import { RestaurantJsonLd } from "../components/restaurant-json-ld";
import { StoryTeaser } from "../components/story-teaser";
import { VisitUs } from "../components/visit-us";
import { getFeaturedDishes } from "../services/home-content.service";

async function Favorites({ menuHref }: { menuHref: string }) {
  return <FeaturedDishes dishes={await getFeaturedDishes()} menuHref={menuHref} />;
}

export function HomePage() {
  const { name, description, opensAt, closesAt, shifts, foundedIn, routes } = siteConfig;

  return (
    <>
      <RestaurantJsonLd name={name} description={description} opensAt={opensAt} closesAt={closesAt} />
      <Hero bookingHref={routes.booking} menuHref={routes.menu} foundedIn={foundedIn} />
      <Suspense fallback={<div className="min-h-[36rem]" />}>
        <Favorites menuHref={routes.menu} />
      </Suspense>
      <StoryTeaser foundedIn={foundedIn} aboutHref={routes.about} careersHref={routes.careers} />
      <VisitUs opensAt={opensAt} closesAt={closesAt} shifts={shifts} />
      <SitePhotoCredits />
    </>
  );
}
