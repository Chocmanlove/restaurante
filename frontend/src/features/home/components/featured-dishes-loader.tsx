"use client";

import { useApi } from "@/shared/hooks/use-api";
import type { MenuCategory } from "@/shared/models/menu.model";
import { Notice } from "@/shared/components/notice";
import { FeaturedDishes } from "./featured-dishes";
import { getFeaturedDishes } from "../services/home-content.service";

interface FeaturedDishesLoaderProps {
  menuHref: string;
}

export function FeaturedDishesLoader({ menuHref }: FeaturedDishesLoaderProps) {
  const { data: categories, error, loading } = useApi<MenuCategory[]>("/carta");

  if (loading) return <div className="min-h-[36rem]" aria-label="Cargando favoritos" />;
  if (error) {
    return (
      <div className="mx-auto max-w-7xl px-[6%] py-20">
        <Notice tone="error">No pudimos cargar los favoritos. Inténtalo en unos minutos.</Notice>
      </div>
    );
  }

  return <FeaturedDishes dishes={getFeaturedDishes(categories)} menuHref={menuHref} />;
}
