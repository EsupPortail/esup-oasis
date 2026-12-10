import React from "react";
import { afterEach, beforeEach, describe, expect, it, vi } from "vitest";
import { act, fireEvent, render, screen } from "@testing-library/react";
import { FilterFieldNom } from "./FilterFieldNom";
import { FiltreAmenagement } from "@controls/Table/AmenagementTableLayout";

describe("FilterFieldNom", () => {
  beforeEach(() => {
    vi.useFakeTimers();
  });

  afterEach(() => {
    vi.useRealTimers();
  });

  it("debounce la saisie avant de mettre à jour le filtre", () => {
    const setFiltre = vi.fn();
    const filtre: FiltreAmenagement = { page: 2, itemsPerPage: 25, nom: "" };

    render(<FilterFieldNom filtreAmenagement={filtre} setFiltreAmenagement={setFiltre} />);

    const input = screen.getByPlaceholderText("Nom du bénéficiaire");
    fireEvent.change(input, { target: { value: "m" } });
    fireEvent.change(input, { target: { value: "ma" } });
    fireEvent.change(input, { target: { value: "martin" } });

    expect(setFiltre).not.toHaveBeenCalled();

    act(() => {
      vi.advanceTimersByTime(349);
    });
    expect(setFiltre).not.toHaveBeenCalled();

    act(() => {
      vi.advanceTimersByTime(1);
    });
    expect(setFiltre).toHaveBeenCalledTimes(1);

    const updater = setFiltre.mock.calls[0][0];
    expect(updater(filtre)).toEqual({ ...filtre, nom: "martin", page: 1 });
  });

  it("met à jour immédiatement quand le champ est vidé", () => {
    const setFiltre = vi.fn();
    const filtre: FiltreAmenagement = { page: 2, itemsPerPage: 25, nom: "martin" };

    render(<FilterFieldNom filtreAmenagement={filtre} setFiltreAmenagement={setFiltre} />);

    const input = screen.getByPlaceholderText("Nom du bénéficiaire");
    fireEvent.change(input, { target: { value: "" } });

    expect(setFiltre).toHaveBeenCalledTimes(1);
    const updater = setFiltre.mock.calls[0][0];
    expect(updater(filtre)).toEqual({ ...filtre, nom: "", page: 1 });
  });

  it("synchronise la valeur affichée lors d'une réinitialisation externe", () => {
    const setFiltre = vi.fn();
    const initial: FiltreAmenagement = { page: 1, itemsPerPage: 25, nom: "martin" };

    const { rerender } = render(
      <FilterFieldNom filtreAmenagement={initial} setFiltreAmenagement={setFiltre} />,
    );

    const input = screen.getByPlaceholderText("Nom du bénéficiaire") as HTMLInputElement;
    expect(input.value).toBe("martin");

    rerender(
      <FilterFieldNom
        filtreAmenagement={{ ...initial, nom: undefined }}
        setFiltreAmenagement={setFiltre}
      />,
    );

    expect(input.value).toBe("");
    expect(setFiltre).not.toHaveBeenCalled();
  });
});
