interface DishPhotoProps {
  src: string | null;
  alt?: string;
  className: string;
}

export function DishPhoto({ src, alt = "", className }: DishPhotoProps) {
  if (!src) return <div aria-hidden="true" className={`shrink-0 bg-arena ${className}`} />;

  // eslint-disable-next-line @next/next/no-img-element -- la sirve la API, ya redimensionada
  return <img src={src} alt={alt} width={800} height={600} loading="lazy" className={`shrink-0 object-cover ${className}`} />;
}
