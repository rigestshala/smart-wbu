import useSWRImmutable from 'swr/immutable'

export const getSemesters = () => {
    const url = 'https://smart.wbu.edu.al/api/semesters';

    const { data, mutate, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        data,
        mutate,
        isLoading,
        isError: error
    }
}