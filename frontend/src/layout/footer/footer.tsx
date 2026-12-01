import { siteConfig } from "@/core/config/site.config";

export function Footer() {
  return (
    <footer className="bg-cafe px-[6%] py-7 text-crema">
      <p>{siteConfig.name}</p>
    </footer>
  );
}
