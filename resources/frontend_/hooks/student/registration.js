import { createContext, useContext } from 'react';

export const RegisterStudentContext = createContext({})
export const UpdateRegisterStudentContext = createContext(null)

export const useRegisterStudentContext = () => {
return useContext(RegisterStudentContext);
}
export 
const useUpdateRegisterStudentContext = () => {
    return useContext(UpdateRegisterStudentContext);
}