# A\Serializable API contract

`A\Serializable` standardizes array, object, JSON and `JsonSerializable`
conversion for small value objects.

`A\SerializableTrait` provides `jsonSerialize()`, `from_json()` and
`from_object()` for classes that implement `to_array()` and `from_array()`.
