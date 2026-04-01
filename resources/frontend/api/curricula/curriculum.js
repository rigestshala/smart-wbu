import useSWRImmutable from 'swr/immutable'

export const getCurriculum = (id) => {
    const url = `https://smart.wbu.edu.al/api/curricula/${id}`;

    const { data, error, isLoading } = useSWRImmutable(url, fetcher)

    return {
        data,
        isLoading,
        isError: error
    }
}