import { createContext, useContext } from 'react';

export const FilterContext = createContext({})
export const UpdateFilterContext = createContext(null)

export const useFilterContext = () => {
    return useContext(FilterContext);
}

export const useUpdateFilterContext = () => {
    return useContext(UpdateFilterContext);
}