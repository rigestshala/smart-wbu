import useSWRImmutable from 'swr/immutable'

export const getCourseRegistration = () => {
    const url = route('api.student.course-registration')
    const { data, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        data,
        isLoading,
        isError: error
    }
}