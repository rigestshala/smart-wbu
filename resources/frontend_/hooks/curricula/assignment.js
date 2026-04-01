import { createContext, useContext } from 'react';

export const AssignmentContext = createContext({})
export const UpdateAssignmentContext = createContext(null)

export const useAssignmentContext = () => {
    return useContext(AssignmentContext);
}

export const useUpdateAssignmentContext = () => {
    return useContext(UpdateAssignmentContext);
}