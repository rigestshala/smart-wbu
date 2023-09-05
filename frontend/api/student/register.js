import useSWRImmutable from 'swr/immutable'

export const getStudentRegistrationData = (admissionId) => {
    const url = route('api.student.register', { admission: admissionId })
    const { data, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        registrationData: data,
        isLoading,
        isError: error
    }
}