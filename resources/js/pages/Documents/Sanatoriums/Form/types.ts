import { Relative } from "../types";

export type FormEmployeeFields = {
  user_name?: string;
  user_name_genitive?: string;
  user_name_dative?: string;
  user_birthday?: string;
  user_organization?: string;
  user_department?: string;
  user_position?: string;
  user_place?: string;
  user_telephone_inner?: string;
  user_telephone_outer?: string;
  user_relatives: Relative[];
};

export type FormSanatoriumFields = {
  sanatorium_id?: number;
  sanatoriumsAdditional: number[];
  any_date_during_vacation: boolean;
  arrival_date_from?: string;
  arrival_date_to?: string;
};

export type FormVacationsFields = {
  vacation_start?: string;
  vacation_end?: string;
};

export type FormFields =
  FormEmployeeFields &
  FormSanatoriumFields &
  FormVacationsFields & {
    to_organization?: string;
    to_manager_name?: string;
    app_date?: string;
  };

export type FormErrors<T> = Partial<Record<keyof T, string>>;
export type FormSetData<T> = <K extends keyof T>(key: K, value: T[K]) => void;
