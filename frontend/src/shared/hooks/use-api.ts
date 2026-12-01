"use client";

import { useCallback, useEffect, useState } from "react";
import { apiRequest } from "@/core/api/api-client";
import { errorMessage } from "@/core/api/api-error";

interface ApiState<T> {
  path: string | null;
  data: T | null;
  error: string | null;
}

/** Lee un recurso de la API; con `path` nulo no hace nada. */
export function useApi<T>(path: string | null) {
  const [state, setState] = useState<ApiState<T>>({ path: null, data: null, error: null });
  const [version, setVersion] = useState(0);

  useEffect(() => {
    if (path === null) return;

    let active = true;
    apiRequest<T>(path)
      .then((data) => active && setState({ path, data, error: null }))
      .catch((error) => active && setState({ path, data: null, error: errorMessage(error) }));

    return () => {
      active = false;
    };
  }, [path, version]);

  const reload = useCallback(() => setVersion((current) => current + 1), []);
  const current = state.path === path;

  return {
    data: current ? state.data : null,
    error: current ? state.error : null,
    loading: path !== null && !current,
    reload,
  };
}
