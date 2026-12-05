

import type { NextConfig } from "next";
import { PHASE_DEVELOPMENT_SERVER } from "next/constants";

const apiUrl = process.env.API_URL ?? "http://127.0.0.1:8000";

export default function nextConfig(phase: string): NextConfig {
  const isDev = phase === PHASE_DEVELOPMENT_SERVER;

  return {
    ...(isDev
      ? {
          skipTrailingSlashRedirect: true,
          async rewrites() {
            return [
              { source: "/v1/:path*", destination: `${apiUrl}/v1/:path*` },
              { source: "/sanctum/:path*", destination: `${apiUrl}/sanctum/:path*` },
            ];
          },
        }
      : { output: "export" }),
    trailingSlash: true,
    turbopack: {
      rules: {
        "*.css": { loaders: ["@tailwindcss/turbopack"], as: "*.css" },
      },
    },
  };
}