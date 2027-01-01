// Prevents ReferenceError during SSR of Link component when globalThis.FormData is undefined.
// Since FormData is only used for instanceof check, properly implementation is not required.
if (typeof FormData === 'undefined') {
    globalThis.FormData = class {
        constructor() {
            throw new Error('Instantiation of FormData not supported.');
        }
    };
}
