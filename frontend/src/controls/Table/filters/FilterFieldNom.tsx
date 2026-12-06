/*
 * Copyright (c) 2024. Esup - Université de Bordeaux
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 * For full copyright and license information please view the LICENSE file distributed with the source code.
 *
 * @author Julien Lemonnier <julien.lemonnier@u-bordeaux.fr>
 */

import React, { useEffect, useState } from "react";
import { Col, Input } from "antd";
import { FiltreAmenagement } from "@controls/Table/AmenagementTableLayout";

interface FilterFieldNomProps {
  filtreAmenagement: FiltreAmenagement;
  setFiltreAmenagement: React.Dispatch<React.SetStateAction<FiltreAmenagement>>;
}

const NOM_DEBOUNCE_MS = 350;

export function FilterFieldNom({ filtreAmenagement, setFiltreAmenagement }: FilterFieldNomProps) {
  const [inputValue, setInputValue] = useState(filtreAmenagement.nom ?? "");

  useEffect(() => {
    setInputValue(filtreAmenagement.nom ?? "");
  }, [filtreAmenagement.nom]);

  useEffect(() => {
    const currentFilterValue = filtreAmenagement.nom ?? "";
    if (inputValue === currentFilterValue) {
      return;
    }

    if (inputValue === "") {
      setFiltreAmenagement((prev) => ({
        ...prev,
        nom: "",
        page: 1,
      }));
      return;
    }

    const timer = window.setTimeout(() => {
      setFiltreAmenagement((prev) => ({
        ...prev,
        nom: inputValue,
        page: 1,
      }));
    }, NOM_DEBOUNCE_MS);

    return () => window.clearTimeout(timer);
  }, [inputValue, filtreAmenagement.nom, setFiltreAmenagement]);

  return (
    <>
      <Col xs={24} sm={24} md={6}>
        Nom du bénéficiaire
      </Col>
      <Col xs={24} sm={24} md={18}>
        <Input
          allowClear
          placeholder="Nom du bénéficiaire"
          value={inputValue}
          onChange={(e) => {
            setInputValue(e.target.value);
          }}
        />
      </Col>
    </>
  );
}
